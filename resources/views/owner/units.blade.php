@extends('layouts.master')
@section('title', 'My Units')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'My Units')
@section('content')
    @php $currency = config('system.currency', '฿'); @endphp
    <div class="container">

        <div class="row items-center">
            <div class="col">
                <h2 class=" text-xl font-semibold">{{ __('portal.my_units') }}</h2>
            </div>
            <div class="col">
                <x-owner-property-filter :owner-properties="$ownerProperties" :selected-property-id="$selectedPropertyId" />
            </div>
        </div>

        @forelse($ownerships as $ownership)@php $unit = $ownership->unit;
            $lease = $unit?->activeLeases->first(); @endphp
            <div class="card mb-6">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-5">
                        <div>
                            <div class="fs-3 fw-bold">{{ $unit?->code }}</div>
                            <div class="text-muted">{{ $unit?->property?->name }} — {{ $unit?->building?->name }} · Floor
                                {{ $unit?->floor }}</div>
                        </div><span
                            class="badge badge-light-{{ $unit?->unit_status === \App\Enums\UnitStatusEnum::Occupied ? 'success' : 'primary' }}">{{ $unit?->unit_status?->label() }}</span>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="bg-light rounded p-4">
                                <div class="text-muted fs-7">{{ __('default.type') }}</div>
                                <div class="fw-bold">{{ $unit?->unit_type?->label() }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light rounded p-4">
                                <div class="text-muted fs-7">{{ __('default.area') }}</div>
                                <div class="fw-bold">{{ $unit?->area }} m²</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light rounded p-4">
                                <div class="text-muted fs-7">Rent/mo</div>
                                <div class="fw-bold">{{ $currency }}{{ number_format($unit?->monthly_price) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light rounded p-4">
                                <div class="text-muted fs-7">Monthly Charges</div>
                                <div class="fw-bold">{{ $currency }}{{ number_format($monthlyFees[$unit?->id] ?? 0) }}</div>
                            </div>
                        </div>
                    </div>@if($lease)
                        <div class="bg-light-success rounded p-4 mt-4 d-flex justify-content-between">
                            <div>
                                <div class="fw-bold">{{ $lease->tenant?->name }}</div>
                                <div class="text-muted fs-7">Current tenant · Lease until {{ $lease->end_date?->format('d M Y') }}
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">{{ $currency }}{{ number_format($lease->montly_rent_fee) }}/mo</div>
                            </div>
                    </div>@endif @if(($openMaintenance[$unit?->id] ?? 0) > 0)
                        <div class="text-warning mt-4"><i class="bi bi-tools"></i> {{ $openMaintenance[$unit->id] }} open
                    maintenance request(s)</div>@endif
                </div>
            </div>
        @empty<div class="card">
            <div class="card-body text-center text-muted py-10">No units registered to your account.</div>
        </div>@endforelse
    </div>
@endsection