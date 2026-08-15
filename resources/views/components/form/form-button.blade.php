<div class="row mb-3 align-items-center">
    @csrf
    <div class="col-auto me-auto">
        <h2 style="color: #464E5F;">
            {{ $formMode == 'edit' ? 'Edit' : 'Create' }} {{ $formTitle }}
            @if (isset($item->id))
                <span class="text-muted">[{{ $item->id }}]</span>
            @endif
        </h2>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save"></i>
            Save 
        </button>
        <button class="btn btn-secondary btn-sm cancel" type="button"
            onclick="window.location.href='{{ $backRoute }}'">
            <i class="fa fa-times" aria-hidden="true"></i> {{ __('default.cancel') }}
        </button>
    </div>
</div>
