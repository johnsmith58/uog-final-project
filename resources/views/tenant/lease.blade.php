@extends('layouts.master')
@section('title', 'My Lease')
@section('breadcrumb', 'Tenant Portal')
@section('breadcrumb-info', 'My Lease')
@section('content')
    @php $currency = config('system.currency', '฿'); @endphp
    <div class="container">
        <x-tenant-portal-menu />
        <h2 class="mb-6 fs-3 fw-bold">{{ __('portal.my_lease') }}</h2>
        @if($lease)
            <div class="card mb-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="fw-bold fs-5">{{ $lease->unit?->code }} — {{ $lease->unit?->property?->name }}</div>
                            <div class="text-muted fs-7">Lease #{{ str($lease->id)->limit(8, '') }}</div>
                        </div><span class="badge badge-light-success">{{ $lease->lease_status->label() }}</span>
                    </div>
                    <div class="row g-4 mt-3">
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('default.start_date') }}</div>
                                <b>{{ $lease->start_date?->format('d M Y') }}</b>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('default.end_date') }}</div>
                                <b>{{ $lease->end_date?->format('d M Y') }}</b>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('portal.monthly_rent') }}</div>
                                <b>{{ formatMoney($lease->montly_rent_fee) }}</b>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-4 rounded">
                                <div class="text-muted fs-7">{{ __('ui.security_deposit') }}</div>
                                <b>{{ formatMoney($lease->security_deposit_fee) }}</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-2">
                <div class="card-header">
                    <h3 class="card-title">{{ __('ui.unit_details') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-4 mb-2">
                            <div class="bg-light p-4 rounded">{{ __('ui.unit_number') }}<br><b>{{ $lease->unit?->code }}</b>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="bg-light p-4 rounded">
                                {{ __('default.building') }}<br><b>{{ $lease->unit?->building?->name }}</b>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="bg-light p-4 rounded">{{ __('default.floor') }}<br><b>{{ $lease->unit?->floor }}</b>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="bg-light p-4 rounded">
                                {{ __('default.type') }}<br><b>{{ $lease->unit?->unit_type?->label() }}</b>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="bg-light p-4 rounded">{{ __('default.area') }}<br><b>{{ $lease->unit?->area }} m²</b>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="bg-light p-4 rounded">
                                {{ __('ui.maintenance_fee') }}<br><b>{{ formatMoney($maintenanceFee) }}/mo</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('ui.owner_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="fw-bold mb-2">{{ $owner?->name ?? '—' }}</div>
                    <div class="text-muted"><i class="bi bi-envelope"></i> {{ $owner?->email ?? '—' }} &nbsp; <i
                            class="bi bi-telephone"></i> {{ $owner?->phone_number ?? '—' }}</div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body text-center text-muted py-10">{{ __('ui.no_active_lease_found') }}</div>
            </div>
        @endif
    </div>
@endsection
