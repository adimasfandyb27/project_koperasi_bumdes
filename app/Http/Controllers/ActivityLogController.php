<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = Activity::query()
                ->leftJoin('users', 'activity_log.causer_id', '=', 'users.id')
                ->select('activity_log.*', 'users.name as user_name');

            // SEARCH
            if (!empty($request->search['value'])) {
                $search = $request->search['value'];

                $query->where(function ($q) use ($search) {
                    $q->where('activity_log.description', 'like', "%{$search}%")
                        ->orWhere('activity_log.log_name', 'like', "%{$search}%")
                        ->orWhere('users.name', 'like', "%{$search}%");
                });
            }

            // FILTER USER
            if ($request->user_id) {
                $query->where('activity_log.causer_id', $request->user_id);
            }

            /**
             * ✅ INI BAGIAN PENTING: ORDERING (ASC / DESC)
             */
            if ($request->has('order')) {

                $columns = [
                    0 => null, // index (DT_RowIndex)
                    1 => 'users.name',
                    2 => 'activity_log.description',
                    3 => 'activity_log.subject_type',
                    4 => 'activity_log.created_at',
                ];

                $orderIndex = $request->order[0]['column'];
                $orderDir   = $request->order[0]['dir'];

                if (isset($columns[$orderIndex]) && $columns[$orderIndex]) {
                    $query->orderBy($columns[$orderIndex], $orderDir);
                } else {
                    $query->orderBy('activity_log.created_at', 'desc');
                }
            } else {
                $query->orderBy('activity_log.created_at', 'desc');
            }

            return DataTables::of($query)
                ->addIndexColumn()

                ->addColumn('user', function ($row) {
                    return $row->user_name ?? 'System';
                })

                ->addColumn('date', function ($row) {
                    return $row->created_at->format('d M Y H:i');
                })

                ->addColumn('subject', function ($row) {
                    return class_basename($row->subject_type) . ' #' . $row->subject_id;
                })

                ->rawColumns(['user', 'subject'])
                ->make(true);
        }

        $users = User::orderBy('name')->get();

        return view('activity.index', compact('users'));
    }
}
