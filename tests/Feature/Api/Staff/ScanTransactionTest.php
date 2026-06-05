<?php

namespace Tests\Feature\Api\Staff;

use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Feature\Api\CreatesApiFixtures;
use Tests\TestCase;

/// End-to-end coverage of the merchant keystone: scan/lookup, manual member
/// search, the transaction record (points + idempotency), and today's totals.
class ScanTransactionTest extends TestCase
{
    use RefreshDatabase;
    use CreatesApiFixtures;

    public function test_qr_lookup_returns_member_and_privileges(): void
    {
        $staff  = $this->makeStaff();
        $member = $this->makeMember(['member_fname' => 'Antoniette', 'member_lname' => 'Chiu']);
        $tpl    = $this->makeCardTemplate(['promo_code' => 'Leisure Card']);
        $this->issueCard($member, $tpl, ['Free Coffee', 'Spa Discount']);

        $token = JWT::encode(
            ['member_id' => $member->id, 'iat' => time(), 'exp' => time() + 60],
            config('app.key'),
            'HS256',
        );

        Sanctum::actingAs($staff);

        $this->postJson('/api/v1/scan/lookup', ['qr_payload' => $token])
            ->assertOk()
            ->assertJsonPath('data.type', 'member')
            ->assertJsonPath('data.member.id', $member->id)
            ->assertJsonPath('data.member.tier', 'Leisure Card')
            ->assertJsonPath('data.member.every_spent', 100)
            ->assertJsonCount(2, 'data.privileges');
    }

    public function test_lookup_rejects_an_invalid_token(): void
    {
        Sanctum::actingAs($this->makeStaff());

        $this->postJson('/api/v1/scan/lookup', ['qr_payload' => 'not-a-jwt'])
            ->assertStatus(422);
    }

    public function test_lookup_is_forbidden_for_a_member(): void
    {
        // A member token must not be able to drive the staff scanner.
        Sanctum::actingAs($this->makeMember());

        $this->postJson('/api/v1/scan/lookup', ['qr_payload' => 'x'])
            ->assertStatus(403);
    }

    public function test_member_search_matches_by_name(): void
    {
        $staff  = $this->makeStaff();
        $member = $this->makeMember(['member_fname' => 'Antoniette', 'member_lname' => 'Chiu']);
        $tpl    = $this->makeCardTemplate();
        $this->issueCard($member, $tpl);

        Sanctum::actingAs($staff);

        $this->getJson('/api/v1/scan/members?search=chiu')
            ->assertOk()
            ->assertJsonPath('data.0.id', $member->id)
            ->assertJsonPath('data.0.has_card', true);
    }

    public function test_member_search_requires_two_characters(): void
    {
        Sanctum::actingAs($this->makeStaff());

        $this->getJson('/api/v1/scan/members?search=a')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_member_context_by_id_returns_txn_shape(): void
    {
        $staff  = $this->makeStaff();
        $member = $this->makeMember();
        $tpl    = $this->makeCardTemplate();
        $this->issueCard($member, $tpl, ['Free Coffee']);

        Sanctum::actingAs($staff);

        $this->getJson("/api/v1/scan/members/{$member->id}")
            ->assertOk()
            ->assertJsonPath('data.type', 'member')
            ->assertJsonPath('data.member.id', $member->id)
            ->assertJsonCount(1, 'data.privileges');
    }

    public function test_transaction_awards_points_and_records_a_receipt(): void
    {
        $this->setEverySpent(100);
        $staff  = $this->makeStaff();
        $member = $this->makeMember();
        $tpl    = $this->makeCardTemplate();
        [$card, $privs] = $this->issueCard($member, $tpl, ['Free Coffee']);

        Sanctum::actingAs($staff);

        $this->postJson('/api/v1/transactions', [
            'member_id'     => $member->id,
            'member_lop_id' => $privs[0]->id,
            'amount'        => 1500,
        ])
            ->assertStatus(201)
            ->assertJsonPath('data.points_earned', 15)
            ->assertJsonPath('data.total_amount', '1500.00');

        $this->assertDatabaseHas('members_claimed', [
            'member_id'          => $member->id,
            'member_promo_id'    => $card->id,
            'user_id_of_company' => $staff->id,
            'points_earned'      => 15,
        ]);
    }

    public function test_transaction_is_idempotent_with_a_key(): void
    {
        $this->setEverySpent(100);
        $staff  = $this->makeStaff();
        $member = $this->makeMember();
        $tpl    = $this->makeCardTemplate();
        [, $privs] = $this->issueCard($member, $tpl, ['Free Coffee']);

        Sanctum::actingAs($staff);

        $payload = ['member_id' => $member->id, 'member_lop_id' => $privs[0]->id, 'amount' => 1000];
        $headers = ['Idempotency-Key' => 'test-key-123'];

        $first  = $this->postJson('/api/v1/transactions', $payload, $headers)->assertStatus(201);
        $second = $this->postJson('/api/v1/transactions', $payload, $headers)->assertOk();

        $second->assertJsonPath('idempotent', true)
            ->assertJsonPath('data.id', $first->json('data.id'));

        // Only one row should exist despite two POSTs.
        $this->assertSame(1, \DB::table('members_claimed')->where('member_id', $member->id)->count());
    }

    public function test_transaction_requires_an_active_card(): void
    {
        $this->setEverySpent(100);
        $staff  = $this->makeStaff();
        $member = $this->makeMember(); // no card issued

        Sanctum::actingAs($staff);

        $this->postJson('/api/v1/transactions', [
            'member_id'     => $member->id,
            'member_lop_id' => 999999,
            'amount'        => 500,
        ])->assertStatus(422);
    }

    public function test_today_reflects_recorded_transactions(): void
    {
        $this->setEverySpent(100);
        $staff  = $this->makeStaff();
        $member = $this->makeMember();
        $tpl    = $this->makeCardTemplate();
        [, $privs] = $this->issueCard($member, $tpl, ['Free Coffee']);

        Sanctum::actingAs($staff);

        $this->postJson('/api/v1/transactions', [
            'member_id'     => $member->id,
            'member_lop_id' => $privs[0]->id,
            'amount'        => 1500,
        ])->assertStatus(201);

        $this->getJson('/api/v1/staff/today')
            ->assertOk()
            ->assertJsonPath('data.transactions', 1)
            ->assertJsonPath('data.gross_amount', 1500)
            ->assertJsonPath('data.points_issued', 15);
    }
}
