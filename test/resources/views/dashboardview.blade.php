@extends('layouts.layout')

@section('one_page_css')
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
@endsection
@section('one_page_js')
    <!-- ChartJS -->
    <script src="{{ asset('assets/plugins/chart.js/Chart.min.js') }}"></script>
@endsection
@section('content')
    <style>
        .custom-box {
            height: 100px;
        }

        .custom-box .info-box {
            height: inherit;
        }
    </style>




    <div class="row col-12">




        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-user-injured"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex">@lang('Total Patients:') <span class="info-box-number">
                            {{ $dashboardCounts['patients'] }}</span></span>
                    
                            <a href='{{ route('patient-details.index') }}' class="text-decoration-underline"
                        >View All</a>
                        <br/>

                        <a href='{{ route('patient-details.create') }}' class="text-decoration-underline"
                        >Create New Patient</a>
                        
                    
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-calendar-check"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex">@lang('Total Appointments:')<span class="info-box-number">
                            {{ $dashboardCounts['appointments'] }}</span></span>
                    
                            
                        
                        <a href='{{ route('patient-appointments.index') }}' class="text-decoration-underline"
                        >View All</a><br/>
                        <a href='{{ route('patient-appointments.create') }}' class="text-decoration-underline"
                        >Create New Appointment</a>
                    
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-user-md"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex">@lang('Doctors: ')<span class="info-box-number">
                            {{ $dashboardCounts['doctors'] }}</span></span>
                    
                    <a href='{{ route('doctor-details.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('doctor-details.create') }}' class="text-decoration-underline"
                        style="">Creat New Doctor</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-bezier-curve"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex">@lang('Exam & Investigations'):<span
                            class="info-box-number">{{ $dashboardCounts['exam_investigation'] }}</span></span>
                    <a href='{{ route('exam-investigations.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('exam-investigations.create') }}' class="text-decoration-underline"
                        style="">Create New</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-file-alt"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex">@lang('Treatment Plans: ')<span
                            class="info-box-number">{{ $dashboardCounts['treatment_plans'] }}</span> </span>
                    <a href='{{ route('patient-treatment-plans.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('patient-treatment-plans.create') }}' class="text-decoration-underline"
                        style="">Create New Treatment</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-pills"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex">@lang('Prescriptions: ')<span
                            class="info-box-number">{{ $dashboardCounts['prescriptions'] }}</span> </span>
                    <a href='{{ route('prescriptions.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('prescriptions.create') }}' class="text-decoration-underline"
                        style="">Create New Prescription</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-file-invoice-dollar"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex">@lang('Total Invoices:') <span
                            class="info-box-number">{{ $dashboardCounts['invoices'] }}</span></span>
                            <?php /*  ?>
                    <span class="info-box-text d-flex">@lang('Total Amount:')<span
                            class="info-box-number">{{ ($dashboardCounts['total']-$dashboardCounts['totaldiscount']) }}</span></span>
                    <span class="info-box-text d-flex">@lang('Paid Amount:')<span
                            class="info-box-number">{{ $dashboardCounts['paid'] }}</span></span>
                    <span class="info-box-text d-flex">@lang('Due Amount:')<span
                            class="info-box-number">{{ $dashboardCounts['total'] - $dashboardCounts['paid'] }}</span></span>
                    <?php */ ?>
                            <a href='{{ route('invoices.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('invoices.create') }}' class="text-decoration-underline"
                        style="">Create New Invoice</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-money-check"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex  ">@lang('Expense Counts: ')<span
                            class="info-box-number ">{{ $dashboardCounts['payments'] }}</span></span>
                    
                    <a href='{{ route('payments.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('payments.create') }}' class="text-decoration-underline"
                        style="">Add New Expense</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-money-check"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex  ">@lang('Lab Reports: ')<span
                            class="info-box-number ">{{ $dashboardCounts['labReports'] }} </span></span>
                    <a href='{{ route('lab-reports.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('lab-reports.create') }}' class="text-decoration-underline"
                        style="">Create New Lab Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-flag"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex  ">@lang('Insurances: ')<span
                            class="info-box-number ">{{ $dashboardCounts['insuranceProviders'] }} </span></span>
                    <a href='{{ route('insurance-providers.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('insurance-providers.create') }}' class="text-decoration-underline"
                        style="">Create New Insurance</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-vial"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex  ">@lang('Inventories: ')<span
                            class="info-box-number ">{{ $dashboardCounts['inventories'] }} </span></span>
                    <a href='{{ route('inventories.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('inventories.create') }}' class="text-decoration-underline"
                        style="">Create New Inventory</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-4 mt-3 custom-box" style="text-decoration: none;">
            <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-tasks"></i></span>
                <div class="info-box-content" style="position:relative;">
                    <span class="info-box-text d-flex  ">@lang('Tasks: ')<span
                            class="info-box-number ">{{ $dashboardCounts['tasks'] }} </span></span>
                    <a href='{{ route('tasks.index') }}' class="text-decoration-underline"
                        style="">View All</a>
                        <br/>
                        <a href='{{ route('tasks.create') }}' class="text-decoration-underline"
                        style="">Create New Task</a>
                </div>
            </div>
        </div>

    </div>
    </div>

    {{-- <div class="row">
        <div class="col-md-12">
            <!-- BAR CHART -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title custom-color-white">@lang('Monthly Debit/Credit')</h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="barChart" class="custom-dashbord-mix"></canvas>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div> --}}

    {{-- <div class="row">
        <div class="col-md-6">
            <!-- BAR CHART -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title custom-color-white">{{ date('Y') }} @lang('Debit/Credit') </h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="donutChart1" class="custom-dashbord-mix"></canvas>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <div class="col-md-6">
            <!-- BAR CHART -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title custom-color-white">@lang('Overall Debit/Credit')</h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="donutChart2" class="custom-dashbord-mix"></canvas>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div> --}}
@endsection

@push('footer')
    <script src="{{ asset('assets/js/custom/dashboard/view.js') }}"></script>
@endpush
