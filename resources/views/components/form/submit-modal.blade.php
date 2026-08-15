<div>
    <button type="button" class="btn btn-sm btn-light-primary align-self-center flex flex-row mr-2" data-bs-toggle="modal"
        data-bs-target="#custom-submit-modal">
        <i class="bi bi-plus fs-4 me-1"></i>
        <span>{{ $btnTxt }}</span>
    </button>

    <div class="modal fade" tabindex="-1" id="custom-submit-modal">
        <div class="modal-dialog" style="max-width: 65%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-semibold text-xl">{{ $title }}</h3>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="{{ __('default.close') }}">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <!--end::Close-->
                </div>

                <div class="modal-body">
                    {{ $slot }}
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('default.close') }}</button>
                    <button type="button" class="btn btn-primary modal-btn-submit">{{ $submitBtnTxt }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $('.modal-btn-submit').on('click', function () {

            var formData = new FormData();
            //get all input value from previous modal-body div and append to formData
            $(this).closest('.modal').find('.modal-body').find('input, select, textarea').each(function () {
                var name = $(this).attr('name');
                if (!name) {
                    return;
                }

                if (this.type === 'file') {
                    if (this.files.length) {
                        formData.append(name, this.files[0]);
                    }
                    return;
                }

                formData.append(name, $(this).val());
            });

            var modal = $(this).closest('.modal');

            Swal.fire({
                title: "Submitting...",
                html: "Please wait while we submit your request.",
                didOpen: () => {

                    //whilte submitting, disable all button in the modal and input fields
                    $(this).closest('.modal').find('.modal-body').find('input, select, textarea, button').attr('disabled', true);

                    Swal.showLoading();

                    $.ajax({
                        url: '{{ $formUrl }}',
                        type: 'post',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            Swal.hideLoading();
                            Swal.fire({
                                title: "Submission Successful",
                                text: response.message,
                                icon: "success",
                                buttonsStyling: false,
                                showCancelButton: false,
                                customClass: {
                                    confirmButton: "btn btn-primary",
                                    cancelButton: 'btn btn-danger'
                                }
                            }).then(() => {
                                location.reload()
                            })
                        },
                        error: function (xhr) {
                            Swal.hideLoading();
                            modal.find('.modal-body').find('input, select, textarea, button').attr('disabled', false);

                            Swal.fire({
                                title: "Submission Failed",
                                text: xhr.responseJSON?.message || 'Unable to submit the form.',
                                icon: "error",
                                buttonsStyling: false,
                                showCancelButton: false,
                                customClass: {
                                    confirmButton: "btn btn-primary",
                                    cancelButton: 'btn btn-danger'
                                }
                            })
                        }
                    });
                },
            })

        });
    </script>
@endpush
