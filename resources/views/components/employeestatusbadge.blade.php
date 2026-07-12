@php
    $badgeClass = match ($status) {
        'permanent' => 'badge-success', 
        'probation' => 'badge-warning', 
        'terminated' => 'badge-danger',  
        default => 'badge-secondary', 
    };
@endphp

<span class="badge {{ $badgeClass }}">
    {{ strtoupper($value) }}
</span>