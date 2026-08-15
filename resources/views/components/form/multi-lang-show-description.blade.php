@foreach (config('langs') as $key => $val)
    <div class="row mb-7">
        <label class="col-lg-4 fw-semibold text-muted">{{ $inputTitle }} [{{ $val }}]</label>
        <div class="col-lg-8">
            <span class="fw-bold fs-6 text-gray-800">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#kt_modal_1_{{ $inputName }}_{{ $key }}">
                    <i class="fa-solid fa-eye"></i>
                    <span class="ml-3">Click to View</span>
                </button>
            </span>
        </div>
    </div>

    @if (!$slot)
        <div class="modal fade" tabindex="-1" id="kt_modal_1_{{ $inputName }}_{{ $key }}">
            <div class="modal-dialog  !max-w-[500px]">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Preview</h5>

                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                            aria-label="{{ __('default.close') }}">
                            <i class="bi bi-x-lg"></i>
                        </div>
                        <!--end::Close-->
                    </div>

                    <div class="modal-body">
                        <p class="text-gray-800 text-2xl mb-5 font-bold">
                            {!! isset($model) ? $model->{$key . '_name'} : '---' !!}
                        </p>
                        <div class="w-full h-full rounded-md bg-slate-100 border-2 border-slate-300">
                            <img class="w-full h-[200px] rounded-md"
                                src="{{ $model->img_src ? asset($model->img_src) : asset('backend/media/svg/avatars/placeholder.webp') }}"
                                alt="image">
                        </div>

                        <div class="inners-content mt-4">
                            <div class="html-content">
                                {{-- {!! $model->desc ?? '--'!!} --}}
                                {!! isset($model) ? $model->{$key . '_desc'} : '---' !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

@if ($slot)
    {!! $slot !!}
@endif
