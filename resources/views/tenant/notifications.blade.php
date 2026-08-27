@extends('layouts.master')

@section('title', 'Notifications')
@section('breadcrumb', 'Tenant Portal')
@section('breadcrumb-info', 'Notifications')

@section('content')
@php
    $appearance = function ($notification) {
        $text = strtolower(($notification->title ?? '') . ' ' . ($notification->topic ?? ''));

        return match (true) {
            str_contains($text, 'payment') => ['warning', 'bi-credit-card'],
            str_contains($text, 'maintenance') => ['primary', 'bi-tools'],
            str_contains($text, 'lease') => ['info', 'bi-file-earmark-text'],
            default => ['secondary', 'bi-bell'],
        };
    };
@endphp
<div class="container">
    <x-tenant-portal-menu />
    <div class="d-flex justify-content-between align-items-center mb-6">
        <h2 class="mb-0 fs-3 fw-bold">{{ __('notifications.notifications') }}</h2>
        @if($unreadCount)
            <form method="POST" action="{{ route('tenant.notifications.read') }}">@csrf<button class="btn btn-link">Mark all read</button></form>
        @endif
    </div>
    <x-flash-message />

    @forelse($notifications as $notification)
        @php([$style, $icon] = $appearance($notification))
        <div class="card mb-4 {{ $notification->read_at ? 'bg-light' : 'border border-' . $style }}">
            <div class="card-body d-flex justify-content-between align-items-start gap-4">
                <div class="d-flex align-items-start gap-4">
                    <i class="bi {{ $icon }} fs-3 text-{{ $style }}"></i>
                    <div>
                        <div class="fw-bold">{{ $notification->title }}</div>
                        <div class="text-muted mt-1">{{ $notification->body ?? $notification->content ?? 'You have a new notification.' }}</div>
                    </div>
                </div>
                <div class="text-end text-muted fs-7 text-nowrap">
                    {{ $notification->created_at?->diffForHumans() }}
                    @if(!$notification->read_at)<div class="text-{{ $style }}">●</div>@endif
                </div>
            </div>
        </div>
    @empty
        <div class="card"><div class="card-body text-center text-muted py-10">No notifications yet.</div></div>
    @endforelse

    @if($notifications->hasPages())<div>{{ $notifications->links() }}</div>@endif
</div>
@endsection
