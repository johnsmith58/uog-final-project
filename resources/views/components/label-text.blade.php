<div class="row mb-7">
    <label class="col-lg-4 fw-semibold text-muted">{{ $title }}</label>
    <div class="col-lg-8">
        @if ($showStatus)
            <x-badge :status="$status" :value="[__('default.active'), __('default.inactive')]" />
        @elseif($link)
            <a class="underline fw-bold fs-6 text-gray-800" href="{{ $link }}">{{ $value }}</a>
        @else
            <span class="fw-bold fs-6 text-gray-800">{{ $value ?? '---' }}</span>
        @endif
    </div>
</div>