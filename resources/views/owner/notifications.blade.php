@extends('layouts.master')
@section('title', 'Notifications')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'Notifications')
@section('content')
    <div class="container">
        {{-- <x-owner-portal-menu /> --}}
        <div class="d-flex justify-content-between align-items-center mb-6">
        <div class="row items-center">
            <div class="col">
                <h2 class="mb-6 fs-5 font-semibold">{{ __('notifications.notifications') }}</h2>
            </div>
        </div>
            
            @if($unreadCount)
                <form method="POST" action="{{ route('owner.notifications.read') }}">@csrf<button class="btn btn-link">Mark all
            read</button></form>@endif
        </div><x-flash-message />
        @forelse($notifications as $notification)
            <div class="card mb-4 {{ $notification->read_at ? 'bg-light' : 'border border-warning' }}">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div class="d-flex gap-4"><i
                            class="bi bi-bell{{ $notification->read_at ? '' : '-fill' }} fs-3 text-primary"></i>
                        <div>
                            <div class="fw-bold">{{ $notification->title }}</div>
                            <div class="text-muted">
                                {{ $notification->body ?? $notification->content ?? 'You have a new notification.' }}
                            </div>
                        </div>
                    </div>
                    <div class="text-end text-muted fs-7">
                        {{ $notification->created_at->diffForHumans() }}@if(!$notification->read_at)
                        <div class="text-primary">●</div>@endif
                    </div>
                </div>
        </div>@empty<div class="card">
            <div class="card-body text-center text-muted py-10">No notifications yet.</div>
        </div>@endforelse
        @if($notifications->hasPages()){{ $notifications->links() }}@endif
    </div>
@endsection