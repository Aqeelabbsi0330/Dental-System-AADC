@extends('layouts.layout')
<style>
    :root {
        /* Color Variables */
        --color-primary: hsl(0, 0%, 0%);
        --color-secondary: hsl(0, 0%, 30%);
        --color-border: hsl(0, 0%, 20%);
        --color-border-light: hsla(0, 0%, 20%, 0.2);
        --color-background: hsl(0, 0%, 100%);
        --color-gray-light: hsl(0, 0%, 95%);

        /* Typography Variables */
        --font-size-xs: 0.75rem;
        --font-size-sm: 0.875rem;
        --font-size-base: 1rem;
        --font-size-lg: 1.125rem;
        --font-size-xl: 1.25rem;
        --font-weight-normal: 400;
        --font-weight-medium: 500;
        --font-weight-bold: 600;

        /* Spacing Variables */
        --spacing-xs: 0.25rem;
        --spacing-sm: 0.5rem;
        --spacing-md: 1rem;
        --spacing-lg: 1.5rem;
        --spacing-xl: 2rem;

        /* Layout Variables */
        --border-width: 1px;
        --border-style: solid;

        /* Logo Watermark */
        --logo-url: url('{{ asset('assets/images/logo.png') }}');
    }
    .table td,
    .table th {
        padding: 0.4rem !important;
    }

    h6 {
        font-size: 0.9rem !important;
    }

    th {
        font-size: 16px;
    }

    td {
        font-size: 14px;
    }

    /* .mt-custom {
        margin-top: 300px !important;
    }
    .ml-custom {
        margin-left: 200px !important;
    } */

    :root {
        /* Logo Watermark */
        --logo-url: url('{{ asset('assets/images/logo.png') }}');
    }

    .invoice {
        position: relative;
    }

    .invoice::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0vh;
        background-image: var(--logo-url);
        background-repeat: no-repeat;
        background-position: center 45%;
        background-size: 350px auto;
        opacity: 0.05;
        pointer-events: none;
        z-index: 0;
    }

    .invoice>* {
        position: relative;
        z-index: 1;
    }
    .receipt {
        max-width: 900px;
        margin: 0 auto 0 auto;
        background-color: var(--color-background);
        display: flex;
        flex-direction: column;
        gap: 1rem;
        position: relative;
    }

    .receipt::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        /* bottom: 30vh; */
        bottom: 300px;
        background-image: var(--logo-url);
        background-repeat: no-repeat;
        background-position: center 45%;
        background-size: 350px auto;
        opacity: 0.05;
        pointer-events: none;
        z-index: 0;
    }

    .receipt>* {
        position: relative;
        z-index: 1;
    }

    /* Element: Receipt Header */
    .receipt__header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        min-height: 80px;
        padding-top: 1rem;
    }

    .receipt__logo {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .receipt__logo-img {
        max-height: 60px;
        max-width: 120px;
        object-fit: contain;
    }

    .receipt__clinic-name {
        font-size: var(--font-size-xl);
        font-weight: var(--font-weight-bold);
        text-align: center;
        flex: 1;
    }

    .receipt__doctor-info {}

    .receipt__doctor-name {
        font-size: var(--font-size-lg);
        font-weight: var(--font-weight-bold);
        margin-bottom: var(--spacing-xs);
    }
     .receipt__clinic-address {
        width: 50%;
        margin: 0 auto;
        text-align: center;
    }

    .receipt__doctor-designation {
        font-size: var(--font-size-sm);
        font-weight: var(--font-weight-normal);
        margin-bottom: var(--spacing-xs);
    }

    .receipt__doctor-qualification {
        font-size: var(--font-size-sm);
        font-weight: var(--font-weight-normal);
    }

    /* Element: Receipt Details Section */
    .receipt__details-section {
        display: flex;
        border-bottom: var(--border-width) var(--border-style) var(--color-border-light);
    }
    .patient-info {
        flex: 1;
        place-content: center;
        font-weight: var(--font-weight-bold);
    }

    .patient-info__row {
        display: flex;
        /* min-height: 40px; */
        align-items: center;
    }

    .patient-info__row:last-child {
        border-bottom: none;
    }

    .patient-info__label {
        font-size: var(--font-size-sm);
    }

    .patient-info__value {
        font-size: var(--font-size-sm);
        padding: 0.2rem var(--spacing-sm);
    }
     .receipt-meta {
        flex: 1;
        font-weight: var(--font-weight-bold);
    }

    .receipt-meta__title {
        font-size: var(--font-size-xl);
        font-weight: var(--font-weight-bold);
        margin-bottom: var(--spacing-xs);
        text-align: end;
    }

    .receipt-meta__detail {
        font-size: var(--font-size-sm);
        line-height: 1.5;
        text-align: end;
    }

</style>
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('prescriptions.index') }}">@lang('Prescription')</a>
                        </li>
                        <li class="breadcrumb-item active">@lang('Prescription Info')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">@lang('Prescription Info')</h3>
                    <div class="card-tools">
                        @can('prescription-update')
                            <a href="{{ route('prescriptions.edit', $prescription) }}?user_id={{ $prescription->user_id }}"
                                class="btn btn-info">@lang('Edit')</a>
                        @endcan
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print"></i> Print</button>
                    </div>
                </div>
                <div id="print-area" class="card-body">
                    <div class="row mt-custom">
                        <div class="col-12">
                            <div class="invoice p-3 mb-5">
                                <div class="receipt">
                                    <!-- Receipt Header -->
                                    <div class="receipt__header">
                                            <div class="receipt__logo">
                                                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo"
                                                    class="receipt__logo-img">
                                            </div>
                                        <div class="flex-grow-1 text-center column">

                                            <div class="receipt__clinic-name">{{ $applicationSettings[0]['item_name'] }}</div>
                                            <div class="receipt__clinic-contact">
                                                {{ $applicationSettings[0]['contact'] }}
                                            </div>
                                            <div class="receipt__clinic-address">{{ $applicationSettings[0]['company_address'] }}</div>
                                        </div>
                                        <div class="receipt__doctor-info">
                                            <div class="receipt__doctor-name">{{ $prescription->doctor->name ?? 'N/A' }}</div>
                                            <div class="receipt__doctor-designation">{{$prescription->doctor->designation}}</div>
                                            <div class="receipt__doctor-qualification">{{$prescription->doctor->specialist}}</div>
                                        </div>
                                    </div>

                                    <!-- Patient Details and Receipt Info Section -->
                                    <div class="receipt__details-section">
                                        <div class="patient-info">
                                            <div class="patient-info__row">
                                                <span class="patient-info__label">NAME:</span>
                                                <span class="patient-info__value">{{ $prescription->user->name }}</span>
                                            </div>
                                            <div class="patient-info__row">
                                                <span class="patient-info__label">MR#:</span>
                                                <span
                                                    class="patient-info__value">{{ $prescription->user->patientDetails->mrn_number ?? '' }}</span>
                                            </div>
                                            <div class="patient-info__row">
                                                <span class="patient-info__label">PHONE:</span>
                                                <span class="patient-info__value">{{ $prescription->user->phone }}</span>
                                            </div>
                                            @if($invoice->user->gender){
                                                <div class="patient-info__row">
                                                    <span class="patient-info__label">GENDER:</span>
                                                    <span class="patient-info__value">{{ $invoice->user->gender ?? '' }}</span>
                                                </div>
                                            }
                                            @endif
                                        </div>
                                        <div class="receipt-meta">
                                            <div class="receipt-meta__title">RECEIPT</div>
                                            <div class="receipt-meta__detail">RECEIPT ID:{{$prescription->id}}</div>
                                            <div class="receipt-meta__detail">CREATED ON: {{$prescription->created_at}}</div>
                                            <div class="receipt-meta__detail">PRINTED BY:{{$prescription->doctor->name}}</div>
                                        </div>
                                    </div>
                                    {{-- <div style="width: 50px; height: 50px;">
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo"
                                            style="width: 100%; height: auto;">
                                    </div>
                                    <div class="row " style="position:relative;">
                                        <h4 style="position: absolute; top:30px; left: 45%;">Prescription</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="pb-3">&nbsp;</h4>
                                        </div>
                                    </div>
                                    <div class="row col-12 m-0 p-0">
                                        <div class="col-4 text-left">
                                            <h6 class="size">Patient: {{ $prescription->user->name }}</h6>
                                        </div> --}}
                                        {{-- <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div> --}}
                                        {{-- <div class="col-8 text-right">
                                            <h6 class="size">@lang('Prescription') no:
                                                {{ str_pad($prescription->id, 4, '0', STR_PAD_LEFT) }}<br />

                                            </h6>
                                        </div>

                                    </div>
                                    <div class="row col-12 p-0 m-0" style=" height: 25px;"> --}}
                                        {{-- <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div> --}}
                                        {{-- <div class="col-4 text-left">
                                            <h6 class="size">Patient: {{ $prescription->user->name }}</h6>
                                        </div> --}}
                                        {{-- <div class="col-4">
                                            <div class="col-8 text-left" style="padding-left: 0px;">
                                                <h6 class="size">@lang('Phone'): {{ $prescription->user->phone }}</h6>
                                            </div>
                                            <div class="col-4">
                                                <h6 class="size">&nbsp;</h6>
                                            </div> --}}
                                            {{-- <h6 class="size">&nbsp;</h6> --}}
                                            {{--
                                        </div>
                                        <div class="col-8 text-right">
                                            <h6 class="size">Doctor: {{ $prescription->doctor->name }}</h6>
                                        </div> --}}

                                        {{--
                                    </div> --}}

                                    {{-- <div class="row col-12 p-0 m-0"> --}}

                                        {{-- <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div> --}}
                                        {{-- <div class="col-8 text-right">
                                            <h6 class="size">@lang('Phone'): {{ $prescription->user->phone }}</h6>
                                        </div> --}}

                                        {{-- </div> --}}
                                    {{-- <div class="row col-12 p-0 m-0"> --}}

                                        {{-- <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div> --}}
                                        {{-- <div class="col-8 text-left">
                                            <h6 class="size">MRN no: {{ $prescription->user->patientDetails->mrn_number ??
                                                '' }}
                                            </h6>
                                        </div> --}}
                                        {{-- <div class="col-4 text-right">
                                            <h6 class="size">
                                                @lang('Date'):
                                                {{ date($companySettings->date_format ?? 'Y-m-d',
                                                strtotime($prescription->prescription_date)) }}
                                                <br>
                                            </h6>
                                        </div> --}}
                                        {{-- <div class="col-4 text-left">
                                            <h6 class="size">Gender: {{ $prescription->user->gender ?? '' }}
                                            </h6>
                                        </div> --}}
                                        {{-- <div class="col-8 text-right">
                                            <h6 class="size">Printed By: {{ $prescription->doctor->name ?? '' }}
                                            </h6>
                                        </div> --}}

                                        {{-- </div> --}}
                                    {{-- <div class="row col-12 p-0 m-0">

                                        <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div>
                                        <div class="col-8 text-right">
                                            <h6 class="size">
                                                @lang('Date'):
                                                {{ date($companySettings->date_format ?? 'Y-m-d',
                                                strtotime($prescription->prescription_date)) }}
                                                <br>
                                            </h6>
                                        </div>

                                    </div> --}}
                                    {{-- <div class="row">
                                        <h4 style="position: absolute; top: 45px; left: 53%;">Prescription</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="pb-3">&nbsp;</h4>
                                        </div>
                                    </div>

                                    <div class="row col-12 m-0 p-0">
                                        <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div>
                                        <div class="col-8 text-right">
                                            <h6 class="size">@lang('Prescription ID'):
                                                {{ str_pad($prescription->id, 4, '0', STR_PAD_LEFT) }}<br />

                                                Doctor: {{ $prescription->doctor->name ?? '-' }}</h6>
                                        </div>

                                    </div> --}}

                                    {{-- <div class="row col-12 m-0 p-0">

                                        <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div>
                                        <div class="col-8 text-right">
                                            <h6 class="size">Patient: {{ $prescription->user->name ?? ' ' }}</h6>
                                        </div>

                                    </div>
                                    <div class="row col-12 m-0 p-0">

                                        <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div>
                                        <div class="col-8 text-right">
                                            <h6 class="size">Phone: {{ $prescription->user->phone ?? '-' }}</h6>
                                        </div>

                                    </div> --}}
                                    {{-- <div class="row col-12 m-0 p-0">

                                        <div class="col-4">
                                            <h6 class="size">&nbsp;</h6>
                                        </div>
                                        <div class="col-8 text-right">
                                            <h6 class="size">Date:
                                                {{ date($companySettings->date_format ?? 'Y-m-d',
                                                strtotime($prescription->prescription_date)) }}
                                            </h6>
                                        </div>

                                    </div> --}}
                                    {{-- <div class="row col-12 m-0 p-0">

                                        <div class="col-4">
                                            <h6 class="size"></h6>
                                        </div>
                                        <div class="col-8 text-right">
                                            <h6 class="size">MRN no:
                                                {{ $prescription->user->patientDetails->mrn_number ?? ' ' }}</h6>
                                        </div>

                                    </div>
                                    <hr class="pb-3"> --}}

                                    {{-- <div style="padding: 40px;">
                                        <p>{{count($prescription->patientmedicineitem)}}</p>
                                    </div> --}}

                                    <div class="row print-area ml-custom" style="margin-bottom:60px !important;">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                {{-- id="t1" class="table custom-table" --}}
                                                <table class="table custom-table" style="border: 1px solid #17a2b8;">
                                                    <thead>
                                                        <tr style="border: 1px solid #5a5c8d!important;">
                                                            <th style="border: 1px solid #5a5c8d!important; color:black !important;"
                                                                class="col-4 col-sm-4 col-md-4 col-lg-4" scope="col">
                                                                @lang('Medicine Name')
                                                            </th>
                                                            <th style="border: 1px solid #5a5c8d!important; color:black !important;"
                                                                class="col-4 col-sm-4 col-md-4 col-lg-4" scope="col">
                                                                @lang('Medicine Type')
                                                            </th>
                                                            <th style="border: 1px solid #5a5c8d!important; color:black !important;"
                                                                class="col-6 col-sm-6 col-md-6 col-lg-6" scope="col">
                                                                @lang('Description')
                                                            </th>
                                                            <th style="border: 1px solid #17a2b8; color:black !important;"
                                                                class="col-8 col-sm-8 col-md-8 col-lg-4" scope="col">
                                                                Duration</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($prescription->patientmedicineitem as $item)
                                                            <tr>
                                                                <td style="border: 1px solid #17a2b8;">
                                                                    {{ $item->ddmedicine->name ?? '-' }}
                                                                </td>
                                                                <td style="border: 1px solid #17a2b8;">
                                                                    {{ $item->ddmedicinetype->name ?? '-' }}
                                                                </td>
                                                                <td style="border: 1px solid #17a2b8;">
                                                                    {{ $item->instruction ?? '-' }}
                                                                </td>

                                                                <td style="border: 1px solid #17a2b8; ">

                                                                    @php
    $days = $item->days ?? 0;
    $weeks = $item->weeks ?? 0;
    $months = $item->months ?? '-';
                                                                    @endphp
                                                                    {{ $days }} Days / {{ $weeks }} Weeks / {{ $months }} Months
                                                                </td>
                                                                </td>

                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row ml-custom">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table  custom-table">
                                                    <thead>
                                                        <tr>
                                                            <th style="border: 1px solid #17a2b8; color:black !important;"
                                                                class="col-6 col-sm-6 col-md-6 col-lg-6" scope="col">
                                                                @lang('Note')
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td style="border: 1px solid #17a2b8; ">
                                                                {{ $prescription->note }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
@endsection
