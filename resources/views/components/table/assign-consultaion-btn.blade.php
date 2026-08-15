<p class="btn btn-sm btn-primary align-self-center flex flex-row"  data-bs-toggle="modal" data-bs-target="#assignModal">
        Assign {{$dataName}}
</p>

<div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignPractitionersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignPractitionersModalLabel">Select {{$dataName}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('default.close') }}"></button>
            </div>
            <div class="modal-body">
                <form id="assignConsultationForm"  method="POST" action="{{ route($routeName, ['serviceId' => $serviceId]) }}">
                    @csrf
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('ui.select') }}</th>
                                <th>{{ __('default.name') }}</th>
                            </tr>
                        </thead>
                        <tbody id="practitionersList">
                            @foreach($allData as $practitioner)
                                <tr>
                                    {{-- <td>
                                        <input type="checkbox" class="practitioner-checkbox" name="consultation_methods[]" value="{{ $practitioner['id'] }}">
                                    </td> --}}
                                    <td>
                                        <div class="form-check form-check-custom form-check-solid form-check-sm">
                                            <input class="form-check-input practitioner-checkbox" type="checkbox" name="consultation_methods[]" value="{{ $practitioner['id'] }}" id="flexRadioLg"/>
                                        </div>
                                    </td>
                                    <td>{{ $practitioner['name'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('default.close') }}</button>
                <button type="submit" class="btn btn-success" form="assignConsultationForm">
                    Submit
                </button>
            </div>
        </div>
    </div>
</div>
