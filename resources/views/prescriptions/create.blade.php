@extends('layouts.layout')

@section('content')
    <section class="content-header">
        <meta name="base-url" content="{{ url('/') }}">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <a href="{{ route('prescriptions.index') }}" class="btn btn-outline btn-info">
                        <i class="fas fa-eye"></i> @lang('View All')
                    </a>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('prescriptions.index') }}">@lang('Prescription')</a>
                        </li>
                        <li class="breadcrumb-item active">@lang('Add Prescription')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">@lang('Add Prescription')</h3>
                </div>
                <div class="card-body">
                    <form class="form-material form-horizontal" action="{{ route('prescriptions.store') }}"
                          method="POST" enctype="multipart/form-data" data-parsley-validate>
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="user_id">@lang('Select Patient') <b class="ambitious-crimson">*</b></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-injured"></i></span>
                                        </div>
                                        <select name="user_id"
                                                class="form-control select2 @error('user_id') is-invalid @enderror"
                                                id="user_id" required
                                                data-parsley-required-message="@lang('Please select a patient')">
                                            <option value="">--@lang('Select')--</option>
                                            @foreach ($patients->sortBy(fn($patient) => strtolower($patient->name ?? '')) as $patient)
                                                <option value="{{ $patient->id }}"
                                                        {{ old('user_id') == $patient->id ? 'selected' : '' }}>
                                                    {{ $patient->name }} - {{ $patient->patientDetails->mrn_number ?? ' ' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('user_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="prescription_date">@lang('Prescription Date') <b class="ambitious-crimson">*</b></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                        </div>
                                        <input type="text" name="prescription_date" id="prescription_date"
                                               class="form-control flatpickr @error('prescription_date') is-invalid @enderror"
                                               placeholder="@lang('Prescription Date')"
                                               value="{{ old('prescription_date', date('Y-m-d')) }}" required
                                               data-parsley-required-message="@lang('Please select a prescription date')">
                                        @error('prescription_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-info mb-3" data-toggle="collapse" href="#history">
                                    <i class="fas fa-file-alt"></i> @lang('Patient Histories')
                                </button>
                            </div>
                        </div> -->

                        <div id="history" class="collapse">
                            <div class="card-body">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home"
                                           role="tab" aria-controls="home" aria-selected="true">Medical History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile"
                                           role="tab" aria-controls="profile" aria-selected="false">Drug History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="messages-tab" data-toggle="tab" href="#messages"
                                           role="tab" aria-controls="messages" aria-selected="false">Social History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="settings-tab" data-toggle="tab" href="#settings"
                                           role="tab" aria-controls="settings" aria-selected="false">Dental History</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent"
                                     style="border: 1px solid #ccc; margin-top: -1px; padding: 20px;">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel"
                                         aria-labelledby="home-tab">
                                        <div class="col-md-10">
                                            <h3>@lang('Medical History of') {{ $patientName ?? '-' }}</h3>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            @foreach ($patientMedicalHistories as $item)
                                                <div class="col-xl-3 col-md-6 p-3">
                                                    <div class="form-group m-0">
                                                        <label>{{ $item->ddMedicalHistory->title ?? ' ' }}</label>
                                                        <p>{{ $item->comments }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="profile" role="tabpanel"
                                         aria-labelledby="profile-tab">
                                        <div class="col-md-10">
                                            <h3>@lang('Drug History of') {{ $patientName ?? '-' }}</h3>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            @foreach ($patientDrugHistories as $item)
                                                <div class="col-xl-3 col-md-6 p-3">
                                                    <div class="form-group m-0">
                                                        <label>{{ $item->ddDrugHistory->title ?? ' ' }}</label>
                                                        <p>{{ $item->comments }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="messages" role="tabpanel"
                                         aria-labelledby="messages-tab">
                                        <div class="col-md-10">
                                            <h3>@lang('Social History of') {{ $patientName ?? '-' }}</h3>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            @foreach ($patientSocialHistories as $item)
                                                <div class="col-xl-3 col-md-6 p-3">
                                                    <div class="form-group m-0">
                                                        <label>{{ $item->ddSocialHistory->title ?? ' ' }}</label>
                                                        <p>{{ $item->comments }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="settings" role="tabpanel"
                                         aria-labelledby="settings-tab">
                                        <div class="col-md-10">
                                            <h3>@lang('Dental History of') {{ $patientName ?? '-' }}</h3>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            @foreach ($patientDentalHistories as $item)
                                                <div class="col-xl-3 col-md-6 p-3">
                                                    <div class="form-group m-0">
                                                        <label>{{ $item->ddDentalHistory->title ?? ' ' }}</label>
                                                        <p>{{ $item->comments }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table id="medicine-table" class="table table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col">@lang('Medicine Type')</th>
                                                <th scope="col">@lang('Medicine Name')</th>
                                                <th scope="col">@lang('Description')</th>
                                                <th scope="col">@lang('Days')</th>
                                                <th scope="col">@lang('Weeks')</th>
                                                <th scope="col">@lang('Months')</th>
                                                <th scope="col">@lang('Add / Remove')</th>
                                            </tr>
                                        </thead>
                                        <tbody id="medicine-rows">
                                            @if (old('medicine_name'))
                                                @foreach (old('medicine_name') as $key => $value)
                                                    <tr>
                                                        <td>
                                                            <select name="medicine_type[]"
                                                                    class="form-control @error('medicine_type.' . $key) is-invalid @enderror">
                                                                <option value="" disabled>Select Medicine Type</option>
                                                                @foreach ($medicineTypes as $medicineType)
                                                                    <option value="{{ $medicineType->id }}"
                                                                            {{ old('medicine_type.' . $key) == $medicineType->id ? 'selected' : '' }}>
                                                                        {{ $medicineType->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            @error('medicine_type.' . $key)
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </td>
                                                        <td>
                                                            <select name="medicine_name[]"
                                                                    class="form-control @error('medicine_name.' . $key) is-invalid @enderror">
                                                                <option value="" disabled>Select Medicine</option>
                                                                <!-- Options populated via JavaScript -->
                                                            </select>
                                                            @error('medicine_name.' . $key)
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </td>
                                                        <td>
                                                            <input type="text" name="medicine_description[]"
                                                                   class="form-control"
                                                                   value="{{ old('medicine_description.' . $key) }}"
                                                                   placeholder="@lang('Description')">
                                                            @error('medicine_description.' . $key)
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </td>
                                                        <td>
                                                            <select name="days[]"
                                                                    class="form-control @error('days.' . $key) is-invalid @enderror">
                                                                <option value="">Select Days</option>
                                                                @for ($i = 1; $i <= 31; $i++)
                                                                    <option value="{{ $i }}"
                                                                            {{ old('days.' . $key) == $i ? 'selected' : '' }}>
                                                                        {{ $i }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                            @error('days.' . $key)
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </td>
                                                        <td>
                                                            <select name="weeks[]"
                                                                    class="form-control @error('weeks.' . $key) is-invalid @enderror">
                                                                <option value="">Select Week</option>
                                                                @for ($i = 1; $i <= 52; $i++)
                                                                    <option value="{{ $i }}"
                                                                            {{ old('weeks.' . $key) == $i ? 'selected' : '' }}>
                                                                        {{ $i }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                            @error('weeks.' . $key)
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </td>
                                                        <td>
                                                            <select name="months[]"
                                                                    class="form-control @error('months.' . $key) is-invalid @enderror">
                                                                <option value="">Select Month</option>
                                                                @for ($i = 1; $i <= 12; $i++)
                                                                    <option value="{{ $i }}"
                                                                            {{ old('months.' . $key) == $i ? 'selected' : '' }}>
                                                                        {{ $i }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                            @error('months.' . $key)
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-info m-add">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-info m-remove">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td>
                                                        <select name="medicine_type[]"
                                                                class="form-control @error('medicine_type.0') is-invalid @enderror">
                                                            <option value="" disabled selected>Select Medicine Type</option>
                                                            @foreach ($medicineTypes as $medicineType)
                                                                <option value="{{ $medicineType->id }}">{{ $medicineType->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('medicine_type.0')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <select name="medicine_name[]"
                                                                class="form-control @error('medicine_name.0') is-invalid @enderror">
                                                            <option value="" disabled selected>Select Medicine</option>
                                                        </select>
                                                        @error('medicine_name.0')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <input type="text" name="medicine_description[]"
                                                               class="form-control"
                                                               placeholder="@lang('Description')">
                                                        @error('medicine_description.0')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <select name="days[]"
                                                                class="form-control @error('days.0') is-invalid @enderror">
                                                            <option value="">Select Days</option>
                                                            @for ($i = 1; $i <= 31; $i++)
                                                                <option value="{{ $i }}">{{ $i }}</option>
                                                            @endfor
                                                        </select>
                                                        @error('days.0')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <select name="weeks[]"
                                                                class="form-control @error('weeks.0') is-invalid @enderror">
                                                            <option value="">Select Week</option>
                                                            @for ($i = 1; $i <= 52; $i++)
                                                                <option value="{{ $i }}">{{ $i }}</option>
                                                            @endfor
                                                        </select>
                                                        @error('weeks.0')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <select name="months[]"
                                                                class="form-control @error('months.0') is-invalid @enderror">
                                                            <option value="">Select Month</option>
                                                            @for ($i = 1; $i <= 12; $i++)
                                                                <option value="{{ $i }}">{{ $i }}</option>
                                                            @endfor
                                                        </select>
                                                        @error('months.0')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-info m-add">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-info m-remove">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="note">@lang('Note')</label>
                                    <textarea name="note" id="note"
                                              class="form-control @error('note') is-invalid @enderror" rows="4"
                                              placeholder="@lang('Note')">{{ old('note') }}</textarea>
                                    @error('note')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="col-md-8">
                                        <input type="submit" value="{{ __('Submit') }}"
                                               class="btn btn-outline btn-info btn-lg"/>
                                        <a href="{{ route('prescriptions.index') }}"
                                           class="btn btn-outline btn-warning btn-lg">{{ __('Cancel') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setupTeethProceduresDropdown() {
            $(document).ready(function() {
                function getUrlParameter(name) {
                    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
                    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
                    var results = regex.exec(location.search);
                    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
                }
            });
        }

        setupTeethProceduresDropdown();

        $(document).ready(function() {
            function getQueryParam(param) {
                var urlParams = new URLSearchParams(window.location.search);
                return urlParams.get(param);
            }

            // Get user_id from the URL
            var storedUserId = getQueryParam('user_id');
            if (storedUserId) {
                $('#user_id').val(storedUserId);
                fetchProcedures(storedUserId);
            }

            // Fetch procedures on page load
            function fetchProcedures(userId) {
                $.ajax({
                    url: '{{ route('fetchexamination') }}',
                    type: 'GET',
                    data: {
                        user_id: userId
                    },
                    success: function(data) {
                        var examInvestigations = data.examInvestigations;
                        var options = '<option value="" disabled selected>Select Examination</option>';
                        $.each(examInvestigations, function(index, examInvestigation) {
                            options += '<option value="' + examInvestigation.id + '">' +
                                examInvestigation.examination_number + '</option>';
                        });
                        $('#examination_id').html(options);

                        // Store procedures in local storage
                        localStorage.setItem('procedures', JSON.stringify(examInvestigations));
                    },
                    error: function(xhr, status, error) {
                        alert('Failed to fetch Teeth Procedures! Please try again.');
                    }
                });
            }

            // Event listener for user ID change
            // $('#user_id').on('change', function() {
            //     var userId = $(this).val();

            //     // Store the user ID in local storage
            //     localStorage.setItem('user_id', userId);

            //     fetchProcedures(userId);
            // });
            $('#user_id').on('change', function (e) {
                e.stopPropagation(); // ensure koi extra event fire na ho
                var userId = $(this).val();

                // Store the user ID in local storage
                localStorage.setItem('user_id', userId);

                // Call ajax to load procedures
                fetchProcedures(userId);
            });

            // Function to populate procedures from local storage
            function populateProcedures() {
                var storedexamInvestigations = JSON.parse(localStorage.getItem('examInvestigations'));
                if (storedexamInvestigations) {
                    var options = '<option value="" disabled selected>Select Examination</option>';
                    $.each(storedexamInvestigations, function(index, storedexamInvestigation) {
                        options += '<option value="' + storedexamInvestigation.id + '">' +
                            storedexamInvestigation.examination_number + '</option>';
                    });
                    $('#examination_id').html(options);
                }
            }

            // Call the function to populate procedures if they exist in local storage
            populateProcedures();
        });
    </script>
@endsection

@push('footer')
    <script src="{{ asset('assets/js/custom/prescription.js') }}"></script>
@endpush