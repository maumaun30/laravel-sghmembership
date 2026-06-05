<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/// Partner / outlet directory. Outlets are `roles` rows that carry a real
/// uploaded photo (internal SGH departments use the default logo).
class StoreController extends Controller
{
    /// GET /api/v1/stores?search=
    public function index(Request $request): JsonResponse
    {
        $query = DB::table('roles')
            ->where('role_photo', 'not like', '%default%')
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->select('id', 'name', 'organization', 'role_photo');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('organization', 'like', "%{$search}%");
            });
        }

        $rows = $query->orderBy('name')->get();

        return response()->json([
            'data' => $rows->map(fn($r) => [
                'id'    => $r->id,
                'name'  => $r->name,
                'group' => $r->organization,
                'image' => $r->role_photo,
            ]),
        ]);
    }

    /// GET /api/v1/stores/{id}
    public function show(int $id): JsonResponse
    {
        $r = DB::table('roles')
            ->where('id', $id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->first(['id', 'name', 'organization', 'role_photo']);

        abort_if(! $r, 404, 'Store not found.');

        return response()->json([
            'data' => [
                'id'    => $r->id,
                'name'  => $r->name,
                'group' => $r->organization,
                'image' => $r->role_photo,
            ],
        ]);
    }
}
