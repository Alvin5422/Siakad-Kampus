<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $type = trim((string) $request->get('type', ''));
        $actor = trim((string) $request->get('actor', ''));

        $query = DB::table('activity_logs')->latest();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('icon', 'like', '%' . $search . '%')
                    ->orWhere('context', 'like', '%' . $search . '%');
            });
        }

        if ($type !== '') {
            $query->where('type', $type);
        }

        if ($actor !== '') {
            $query->where('actor_name', 'like', '%' . $actor . '%');
        }

        $logs = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => DB::table('activity_logs')->count(),
            'success' => DB::table('activity_logs')->where('type', 'success')->count(),
            'warning' => DB::table('activity_logs')->where('type', 'warning')->count(),
            'error' => DB::table('activity_logs')->where('type', 'error')->count(),
        ];

        return view('superadmin.activity-log.index', compact(
            'logs',
            'stats',
            'search',
            'type',
            'actor'
        ));
    }
}
