@extends('layouts.master')
@section('title', 'Lease Information')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'Lease Information')
@section('content')
    @php $currency = config('system.currency', '฿'); @endphp
    <div class="container">
        
        <div class="row items-center">
            <div class="col">
                <h2 class="text-xl font-semibold">{{ __('default.lease_information') }}</h2>
            </div>
            <div class="col">
                <x-owner-property-filter :owner-properties="$ownerProperties" :selected-property-id="$selectedPropertyId" />
            </div>
        </div>


        @forelse($leases as $lease)@php $days = now()->diffInDays($lease->end_date, false); @endphp
            <div class="card mb-5">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="fw-bold fs-5">{{ $lease->unit?->code }} <span class="text-muted mx-2">›</span>
                                {{ $lease->tenant?->name }}</div>
                            <div class="text-muted fs-7">Lease #{{ str($lease->id)->limit(8, '') }}</div>
                        </div>
                        <div><span
                                class="badge badge-light-{{ $lease->lease_status->value === 'active' ? 'success' : 'secondary' }}">{{ $lease->lease_status->label() }}</span>@if($days !== null)<span
                                class="badge badge-light-{{ $days < 0 ? 'danger' : 'warning' }} ms-2">{{ $days < 0 ? 'Expired' : $days . ' days left' }}</span>@endif
                        </div>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('default.start_date') }}</div>
                                <div class="fw-bold">{{ $lease->start_date?->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('default.end_date') }}</div>
                                <div class="fw-bold">{{ $lease->end_date?->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('portal.monthly_rent') }}</div>
                                <div class="fw-bold">{{ $currency }}{{ number_format($lease->montly_rent_fee) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('ui.security_deposit') }}</div>
                                <div class="fw-bold">{{ $currency }}{{ number_format($lease->security_deposit_fee) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>@empty<div class="card">
            <div class="card-body text-center text-muted py-10">{{ __('ui.no_lease_information_found') }}</div>
        </div>@endforelse
    </div>
@endsection