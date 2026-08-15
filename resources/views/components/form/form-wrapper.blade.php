<x-flash-common-errors />

<x-errors />

<div class="row pb-6 align-items-center form-page-header" style="position: sticky; top: 5rem; z-index: 99; padding-top: 10px">
    @csrf
    <div class="col-auto me-auto">
        @if ($formTitle)
            <div style="width: 100%; height: 100%; justify-content: flex-start; align-items: center; gap: 20px; display: inline-flex">
                <div>
                    <span class="form-page-header-title" style="font-size: 24px; font-family: Poppins; font-weight: 600; word-wrap: break-word">{!! $formTitle !!} </span>
                </div>
                @isset($customBadge)
                {!! $customBadge !!}
                @endisset
            </div>

        @endif
    </div>
    <div class="col-auto">
        @if ($isBackBtnHide == false)
            <button class="btn btn-secondary btn-sm cancel text-gray-600 font-semibold" type="button"
                onclick="window.location.href='{{ str_replace('&amp;', '&', $backRoute) }}'">
                <div class="flex items-center">
                    <img src="{{ asset('backend/media/icons/duotune/akar-icons_arrow-back.svg') }}" style="width: 17px;" alt="" class="mr-2" />
                    <span>{{ __('default.cancel') }}</span>
                </div>
            </button>
        @endif
    </div>
</div>
<div>
    {{ $slot }}
    <input type="hidden" name="submit_type" id="submit_type" value="">
    <input type="hidden" name="submit_model" value="{{ $formTitle }}">

    <div class="mt-8">
        {{ $customBtn ?? '' }}
        @if($isSaveBtnHide == false)
        <button id="saveButton" type="submit" class="btn btn-primary btn-sm" onclick="handleSaveClick(this)"
            data-submit="save" data-icon='<i class="bi bi-pencil-square"></i> Save'>
            <i class="bi bi-pencil-square"></i> {{ __('default.save_changes') }}
        </button>
        @endif
        @if ($isPreviewBtnHide == false)
            <button class="btn btn-success btn-sm" onclick="handleSaveClick(this)" data-submit="preview" type="button"
                data-icon='<i class="bi bi-eye"></i> Preview'>
                <i class="bi bi-eye"></i> Preview
            </button>
        @endif
        @if ($isDraftBtnHide == false)
            <button class="btn btn-warning btn-sm"onclick="handleSaveClick(this)" data-submit="draft" type="button"
                data-icon='<i class="bi bi-file-earmark-post"></i> Draft'>
                <i class="bi bi-file-earmark-post"></i> {{ __('notifications.draft') }}
            </button>
        @endif
        @if ($isBackBtnHide == false)
            <button class="btn btn-secondary btn-sm cancel text-gray-600 font-semibold" type="button"
                onclick="window.location.href='{{ str_replace('&amp;', '&', $backRoute) }}'">
                {{ __('default.cancel') }}
            </button>
        @endif
    </div>

    @php
        $randomId = substr(md5(mt_rand()), 0, 7);
    @endphp

</div>

@push('scripts')
    <script>
        function handleSaveClick(button) {

            //add loading
            button.classList.add('btn-loading');
            button.innerHTML =
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';

            const submitType = button.dataset.submit;
            const icon = button.dataset.icon;
            document.getElementById('submit_type').value = submitType;

            setTimeout(function() {
                button.classList.remove('btn-loading');
                button.innerHTML = icon;
            }, 2000);
        }
    </script>
@endpush
