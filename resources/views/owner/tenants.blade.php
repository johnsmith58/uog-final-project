@extends('layouts.master')
@section('title', 'Current Tenants')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'Tenants')
@section('content')
    <div class="container">

        <div class="row items-center">
            <div class="col">
                <h2 class="text-xl font-semibold">Current Tenants</h2>
            </div>
        </div>
        @forelse($leases as $lease)
            <div class="card mb-5">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex gap-4">
                            <div class="symbol symbol-50px symbol-circle"><span
                                    class="symbol-label bg-light-primary text-primary fw-bold">{{ str($lease->tenant?->name)->substr(0, 1)->upper() }}</span>
                            </div>
                            <div>
                                <div class="fw-bold fs-5">{{ $lease->tenant?->name }}</div>
                                <div class="text-muted fs-7">{{ $lease->tenant?->nationality }} ·
                                    {{ $lease->tenant?->position?->name }}</div>
                                <div class="text-muted fs-7 mt-2"><i class="bi bi-envelope"></i> {{ $lease->tenant?->email }}
                                    &nbsp; <i class="bi bi-telephone"></i> {{ $lease->tenant?->phone_number }}</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">{{ $lease->unit?->code }}</div>
                            <div>{{ config('system.currency', '฿') }}{{ number_format($lease->montly_rent_fee) }}/mo</div>
                            <div class="text-muted fs-7">Until {{ $lease->end_date?->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="border-top mt-4 pt-3 text-muted fs-7">Emergency:
                        {{ $lease->tenant?->emergency_contact_name ?: '—' }}
                        {{ $lease->tenant?->emergency_contact_phone ? '(' . $lease->tenant->emergency_contact_phone . ')' : '' }}
                        <span class="float-end">Tenant since {{ $lease->start_date?->format('d M Y') }}</span></div>
                </div>
        </div>@empty<div class="card">
            <div class="card-body text-center text-muted py-10">No current tenants.</div>
        </div>@endforelse
    </div>
@endsection