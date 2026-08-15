@extends('layouts.master')
@section('title', 'Audit Log')
@section('breadcrumb', 'Audit Log')
@section('breadcrumb-info', 'Audit Log List')
@section('content')
    <div class="container">
        @php
            // type: verify, Login, updated, created, deleted
            function eventColor($type)
            {
                switch ($type) {
                    case 'created':
                        return 'border-green-400 bg-green-400';
                        break;
                    case 'updated':
                        return 'border-yellow-400 bg-yellow-400';
                        break;
                    case 'deleted':
                        return 'border-red-400 bg-red-400';
                        break;
                    case 'Login':
                        return 'border-orange-400 bg-orange-400';
                        break;
                    case 'verify':
                        return 'border-violet-400 bg-violet-400';
                        break;
                    default:
                        return 'border-green-400 bg-green-400';
                }
            }
        @endphp
        <x-table-list
            :list="$lists"
            :list-headers="$tbHeaders"
            route-name="admin.settings.audit-logs"
            title="{{ __('default.audit_log') }}"
            :disable-action="false"
            :disable-addNew="false"
            :disable-search="false"
            :is-disable-bulk-actions="true"
            :disable-filter-status="false"
        >
            <x-slot name="tbody">
                @foreach ($lists as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>
                        <td>
                            <span class="border-2 {{ eventColor($item->event) }} text-white rounded-xl px-2 text-sm">
                                {{ Str::lower($item->event) }}
                            </span>
                        </td>
                        {{-- <td>
                                    @if ($item->getExtraProperty('status'))
                                        <span
                                            class="border-2 @if ($item->getExtraProperty('status') == 'success') border-green-400 bg-green-400 @else border-red-400 bg-red-400 @endif rounded-xl px-2 text-sm text-white">{{ $item->getExtraProperty('status') }}</span>
                                    @endif
                                </td> --}}
                        <td>
                            {{ $item->subject?->name }}
                        </td>
                        <td>{{ $item->log_name }}</td>
                        <td>
                            {{ $item->description }}
                        </td>
                    </tr>
                @endforeach
            </x-slot>
        </x-table-list>
    </div>
@endsection
