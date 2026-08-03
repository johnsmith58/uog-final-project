@extends('layouts.master')

@section('title', 'Contact & Support')
@section('breadcrumb', 'Tenant Portal')
@section('breadcrumb-info', 'Contact & Support')

@section('content')
@php
    $management = config('system.support.management', []);
    $emergencyContacts = config('system.support.emergency', []);
@endphp
<div class="container">
    <x-tenant-portal-menu />
    <h2 class="mb-6">Contact &amp; Support</h2>

    <div class="row g-5">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title">Property Management</h3></div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4 mb-5"><span class="symbol symbol-40px"><span class="symbol-label bg-light"><i class="bi bi-telephone text-primary"></i></span></span><div><div class="text-muted fs-7">Hotline</div><div class="fw-semibold">{{ $management['hotline'] ?? '—' }}</div></div></div>
                    <div class="d-flex align-items-center gap-4 mb-5"><span class="symbol symbol-40px"><span class="symbol-label bg-light"><i class="bi bi-envelope text-primary"></i></span></span><div><div class="text-muted fs-7">Email</div><div class="fw-semibold">{{ $management['email'] ?? '—' }}</div></div></div>
                    <div class="d-flex align-items-center gap-4 mb-5"><span class="symbol symbol-40px"><span class="symbol-label bg-light"><i class="bi bi-geo-alt text-primary"></i></span></span><div><div class="text-muted fs-7">Office</div><div class="fw-semibold">{{ $management['office'] ?? '—' }}</div></div></div>
                    <div class="d-flex align-items-center gap-4"><span class="symbol symbol-40px"><span class="symbol-label bg-light"><i class="bi bi-clock text-primary"></i></span></span><div><div class="text-muted fs-7">Hours</div><div class="fw-semibold">{{ $management['hours'] ?? '—' }}</div></div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h3 class="card-title">Emergency Contacts</h3></div>
                <div class="card-body">
                    @foreach($emergencyContacts as $contact)
                        <div class="d-flex justify-content-between align-items-center rounded bg-light-{{ $contact['style'] ?? 'secondary' }} p-4 mb-3">
                            <span class="fw-semibold text-{{ $contact['style'] ?? 'secondary' }}">{{ $contact['label'] }}</span>
                            <span class="fw-bold text-{{ $contact['style'] ?? 'secondary' }}">{{ $contact['number'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
