<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SystemLogsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search  = $request->query('search');
        $perPage = (int) $request->query('per_page', 30);

        $query = DB::table('system_logs as sl')
            ->leftJoin('users as u', 'u.id', '=', 'sl.user_id')
            ->select(
                'sl.id',
                'sl.user_id',
                DB::raw("CONCAT(COALESCE(u.user_fname,''), ' ', COALESCE(u.user_lname,'')) as user_name"),
                'u.user_email',
                'sl.logs',
                'sl.content_logs',
                'sl.date_created',
                'sl.created_at',
            )
            ->orderBy('sl.id', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('sl.logs', 'like', "%{$search}%")
                  ->orWhere('sl.content_logs', 'like', "%{$search}%")
                  ->orWhere('u.user_fname', 'like', "%{$search}%")
                  ->orWhere('u.user_lname', 'like', "%{$search}%");
            });
        }

        if ($from = $request->query('from')) {
            $query->whereDate('sl.date_created', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->whereDate('sl.date_created', '<=', $to);
        }

        return response()->json($query->paginate($perPage));
    }
}
