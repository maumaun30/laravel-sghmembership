<?php

namespace Tests\Feature\Api;

use App\Models\Members;
use App\Models\Memberslop;
use App\Models\Memberspromo;
use App\Models\Promos;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/// Fixture builders for the legacy domain schema. The core tables have no
/// model factories, so these create minimal-but-valid rows directly.
trait CreatesApiFixtures
{
    protected function makeStaff(array $overrides = []): User
    {
        return User::forceCreate(array_merge([
            'role_id'    => 2,
            'user_name'  => 'teststaff' . uniqid(),
            'user_fname' => 'Test',
            'user_lname' => 'Staff',
            'user_email' => 'staff' . uniqid() . '@example.com',
            'password'   => Hash::make('secret123'),
            'is_active'  => 1,
            'is_deleted' => 0,
        ], $overrides));
    }

    protected function makeMember(array $overrides = []): Members
    {
        return Members::forceCreate(array_merge([
            'account_no'       => (string) random_int(100000000, 999999999),
            'member_fname'     => 'Jane',
            'member_lname'     => 'Cruz',
            'member_email'     => 'member' . uniqid() . '@example.com',
            'member_contactno' => '0917' . random_int(1000000, 9999999),
            'member_status_id' => 1,
            'is_active'        => 1,
            'is_deleted'       => 0,
        ], $overrides));
    }

    protected function makeCardTemplate(array $overrides = []): Promos
    {
        return Promos::forceCreate(array_merge([
            'promo_code'   => 'Leisure Card',
            'promo_amount' => 1000.00,
            'is_status'    => 1,
            'is_active'    => 1,
            'is_deleted'   => 0,
        ], $overrides));
    }

    /// Issues a paid, active card to [$member] with the given privilege names.
    /// Returns [Memberspromo $card, array<Memberslop> $privileges].
    protected function issueCard(Members $member, Promos $template, array $privilegeNames = ['Free Coffee'], array $cardOverrides = []): array
    {
        $card = Memberspromo::forceCreate(array_merge([
            'member_id'          => $member->id,
            'promo_id'           => $template->id,
            'member_duration_id' => 0,
            'is_paid'            => 1,
            'is_expired'         => 0,
        ], $cardOverrides));

        $privileges = [];
        foreach ($privilegeNames as $i => $name) {
            $privileges[] = Memberslop::forceCreate([
                'promo_id'               => $template->id,
                'top_id'                 => 1,
                'lop_id'                 => $i + 1,
                'member_promo_id'        => $card->id,
                'member_top_id'          => 1,
                'member_privilege_name'  => $name,
                'member_is_once_used'    => 0,
                'member_number_of_usage' => 0,
            ]);
        }

        return [$card, $privileges];
    }

    protected function setEverySpent(int $value): Settings
    {
        return Settings::forceCreate(['every_spent' => $value]);
    }
}
