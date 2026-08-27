<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label required fw-bold fs-6">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container text-center">

            <!--begin::Image input-->
            <div class="image-input w-200px h-200px @if($isLandscape) image-input-triangle @else image-input-circle @endif  @if(isset($inputValue)) image-input-outline @else image-input-empty @endif" data-kt-image-input="true"
            style="background-image: url({{ asset($isLandscape ? '/backend/media/svg/avatars/placeholder.webp' : 'backend/media/svg/avatars/blank.svg') }})">
                <!--begin::Image preview wrapper-->
                <div class="image-input-wrapper !w-full h-200px" @if(isset($inputValue)) style="background-image: url({{ asset($inputValue) }}) !important" @endif></div>
                <!--end::Image preview wrapper-->

                <!--begin::Edit button-->
                <label
                    class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                    data-kt-image-input-action="change" data-bs-toggle="tooltip"
                    data-bs-dismiss="click" title="{{ __('default.change_avatar') }}">
                    <i class="bi bi-pencil-fill fs-7"></i>

                    <!--begin::Inputs-->
                    <input type="file" name="{{ $inputName }}" value="{{ old($inputName) }}" accept="image/jpeg,image/png,image/gif" data-profile-image-input data-max-size="1572864" />
                    @if(isset($inputValue))
                        <input type="hidden" name="{{ $inputName }}_current" value="{{ $inputValue }}" />
                    @endif
                    <input type="hidden" name="avatar_remove" />
                    <!--end::Inputs-->
                </label>
                <!--end::Edit button-->

                <!--begin::Cancel button-->
                <span
                    class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                    data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                    data-bs-dismiss="click" title="{{ __('default.remove_avatar') }}">
                    <i class="bi bi-x fs-2"></i>
                </span>
                <!--end::Cancel button-->

                <!--begin::Remove button-->
                <span
                    class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                    data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                    data-bs-dismiss="click" title="Remove avatar">
                    <i class="bi bi-x fs-2"></i>
                </span>
                <!--end::Remove button-->
            </div>
            <!--end::Image input-->

            <div class="fv-plugins-message-container invalid-feedback" data-profile-image-error>
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('change', function (event) {
                const input = event.target.closest('[data-profile-image-input]');

                if (!input || !input.files.length) return;

                const error = input.closest('.form-group').querySelector('[data-profile-image-error]');

                if (input.files[0].size > Number(input.dataset.maxSize)) {
                    input.value = '';
                    error.textContent = 'The profile image must not be larger than 1.5 MB.';
                    error.classList.add('d-block');
                    return;
                }

                error.classList.remove('d-block');
            });
        </script>
    @endpush
@endonce
