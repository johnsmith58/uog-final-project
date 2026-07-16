<div class="{{ $className }}">
    <div class="form-group">
        <label class="col-form-label required fw-bold fs-6">{{ $inputTitle }}</label>
        <div class="fv-row fv-plugins-icon-container">

            <!--begin::Image input-->
            <div class="image-input w-full h-200px @if($isLandscape) image-input-triangle @else image-input-circle @endif  @if(isset($inputValue)) image-input-outline @else image-input-empty @endif" data-kt-image-input="true"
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
                    <input type="file" name="{{ $inputName }}" value="{{ old($inputName) }}" accept="image/*" />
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

            <div class="fv-plugins-message-container invalid-feedback">
                @error($inputName)
                    {{ $message }}
                @enderror
            </div>
        </div>
    </div>
</div>
