<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Spatie\Activitylog\Models\Activity;
use App\Http\Controllers\Traits\Search;

class AuditLogController extends Controller
{
    use Search;

    public function logIndex(Request $request)
    {
        $query = Activity::query();

        $query = $this->applyDateFilter($query, $request->from_date, $request->to_date);

        $order_by = $request->order_by ?? "desc";
        $sort_by = $request->sort_by ?? "created_at";

        $lists = $query->orderBy($sort_by, $order_by)
            ->paginate(Config::get('system.default_paginate'))
            ->appends([
                'from_date' => $request->from_date,
                'to_date' => $request->to_date,
                'order_by' => $request->order_by,
                'sort_by' => $request->sort_by,
            ]);

        $tbHeaders = $this->getListHeaders();

        return view('admin.audit-logs.index', compact(['lists', 'tbHeaders']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                "title" => "Activity Time",
                "column" => "created_at",
                "is_sort" => true
            ],
            [
                "title" => "Type",
                "is_sort" => false
            ],
            [
                "title" => "User",
                "is_sort" => false
            ],
            [
                "title" => "Log Name",
                "is_sort" => false
            ],
            [
                "title" => "Descriptions",
                "is_sort" => false
            ]
        ];
    }
}
