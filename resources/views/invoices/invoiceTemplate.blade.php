@extends('layouts.layout')

<style>
    .table td,
    .table th {
        padding: 0.4rem !important;
    }

    h6 {
        font-size: 0.8rem !important;
    }

    th {
        font-size: 16px;
    }

    td {
        font-size: 14px;
    }

    .mt-custom {
        margin-top: 300px !important;
    }

    .ml-custom {
        margin-left: 200px !important;
    }

    h6 {
        font-size: 0.9rem !important;
    }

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

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        font-size: var(--font-size-base);
        color: var(--color-primary);
        background-color: var(--color-background);
        padding: var(--spacing-md);
        min-height: 100vh;
    }

    /* Block: Receipt */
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

    .receipt__clinic-address {
        width: 50%;
        margin: 0 auto;
        text-align: center;
    }


    .receipt__doctor-info {
        text-align: right;
    }

    .receipt__doctor-qualification {
        /* font-size: var(--font-size-xs); */
        font-size: 12px;

        font-weight: var(--font-weight-normal);
        /* margin-bottom: var(--spacing-xs); */
    }

    .receipt__doctor-name {
        font-size: var(--font-size-lg);
        font-weight: var(--font-weight-bold);
        margin-bottom: var(--spacing-xs);
    }

    .receipt__doctor-designation {

        /* font-size: var(--font-size-sm); */
        font-size: 12px;
        font-weight: var(--font-weight-normal);
        margin-bottom: var(--spacing-xs);
    }

    /* .receipt__doctor-qualification {
        font-size: var(--font-size-sm);
        font-weight: var(--font-weight-normal);
    } */

    /* Element: Receipt Details Section */
    .receipt__details-section {
        display: flex;
        border-bottom: var(--border-width) var(--border-style) var(--color-border-light);
    }

    /* Block: Patient Info */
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

    /* Block: Receipt Meta */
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

    /* Element: Receipt Services Section */
    .receipt__services-section {
        display: flex;
        border-bottom: var(--border-width) var(--border-style) var(--color-border-light);
        margin-bottom: var(--spacing-md);
    }

    /* Block: Services Table */
    .services-table {
        flex: 2;
        border-right: var(--border-width) var(--border-style) var(--color-border-light);
    }

    .services-table__table {
        width: 100%;
        border-collapse: collapse;
    }

    .services-table__header-cell {
        border: var(--border-width) var(--border-style) var(--color-border-light);
        padding: var(--spacing-sm);
        font-size: var(--font-size-xs);
        font-weight: var(--font-weight-bold);
        text-align: left;
        /* background-color: var(--color-gray-light); */
    }

    .services-table__cell {
        border: var(--border-width) var(--border-style) var(--color-border-light);
        padding: var(--spacing-sm);
        font-size: var(--font-size-sm);
        min-height: 30px;
    }

    /* Block: Totals */
    .totals {
        text-align: right;
        flex: 0.8;
        padding: var(--spacing-md);
        padding-right: 0;
    }

    .totals__row {
        display: flex;
        justify-content: space-between;
        padding: var(--spacing-xs) 0;
        font-size: var(--font-size-sm);
    }

    .totals__row:last-child {
        border-bottom: none;
    }

    .totals__label {
        font-weight: var(--font-weight-bold);
    }

    .totals__value {
        min-width: 80px;
        text-align: right;
    }

    /* Block: Payment Totals Section */
    .payment-totals-section {
        display: flex;
    }

    /* Block: Payment History */
    .payment-history {
        flex: 1.2;
    }

    .payment-history__title {
        font-size: var(--font-size-lg);
        font-weight: var(--font-weight-medium);
        padding: var(--spacing-md) 0;
        border-bottom: var(--border-width) var(--border-style) var(--color-border-light);
    }

    .payment-history__table {
        width: 100%;
        border-collapse: collapse;
    }

    .payment-history__header-cell {
        border: var(--border-width) var(--border-style) var(--color-border-light);
        padding: var(--spacing-sm) var(--spacing-md);
        font-size: var(--font-size-sm);
        font-weight: var(--font-weight-bold);
        text-align: left;
        /* background-color: var(--color-gray-light); */
    }

    .payment-history__cell {
        border: var(--border-width) var(--border-style) var(--color-border-light);
        padding: var(--spacing-sm);
        font-size: var(--font-size-sm);
        min-height: 40px;
    }

    /* Block: Notes */
    .notes {
        min-height: 200px;
    }

    .notes__title {
        font-size: var(--font-size-lg);
        font-weight: var(--font-weight-bold);
        padding: var(--spacing-md);
        padding-left: 0;
    }

    .notes__content {
        padding: var(--spacing-md);
        min-height: 150px;
    }

    /* @media print {
        .card-header {
            display: none !important;
        }
    } */
    /* ye main ny ke ha  */
    @media print {
        body * {
            visibility: hidden;
        }

        .receipt,
        .receipt * {
            visibility: visible;
        }

        .receipt {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .card-header,
        .card-tools,
        .btn,
        .no-print {
            display: none !important;
        }
    }
</style>
@section('content')

    {{-- <section class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('invoices.index') }}">@lang('Invoice')</a>
                        </li>
                        <li class="breadcrumb-item active">@lang('Invoice Info')</li>
                    </ol>
                </div>
            </div>
        </div>
    </section> --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">@lang('Invoice Info')</h3>
                    <div class="card-tools">
                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-info">@lang('Edit')</a>
                        <button id="doPrint" class="btn btn-default"><i class="fas fa-print"></i> Print</button>
                    </div>
                </div>
                {{-- <div id="print-area" class="card-body">
                    <div class="row mt-custom">
                        <div class="col-12">
                            <div class="invoice p-3 mb-3">
                                <div class="row " style="position:relative;">
                                    <h4 style="position: absolute; top:30px; left: 45%;">Invoice</h4>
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
                                        <h6 class="size">@lang('Invoice') no:
                                            {{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}<br />

                                        </h6>
                                    </div>

                                </div>

                                <div class="row col-12 p-0 m-0">
                                    <div class="col-4">
                                        <h6 class="size">&nbsp;</h6>
                                    </div>
                                    <div class="col-8 text-right">
                                        <h6 class="size">Patient: {{ $invoice->user->name }}</h6>
                                    </div>

                                </div>

                                <div class="row col-12 p-0 m-0">

                                    <div class="col-4">
                                        <h6 class="size">&nbsp;</h6>
                                    </div>
                                    <div class="col-8 text-right">
                                        <h6 class="size">@lang('Phone'): {{ $invoice->user->phone }}</h6>
                                    </div>

                                </div>
                                <div class="row col-12 p-0 m-0">

                                    <div class="col-4">
                                        <h6 class="size">&nbsp;</h6>
                                    </div>
                                    <div class="col-8 text-right">
                                        <h6 class="size">MRN no: {{ $invoice->user->patientDetails->mrn_number ?? '' }}</h6>
                                    </div>

                                </div>
                                <div class="row col-12 p-0 m-0">

                                    <div class="col-4">
                                        <h6 class="size">&nbsp;</h6>
                                    </div>
                                    <div class="col-8 text-right">
                                        <h6 class="size">
                                            @lang('Date'):
                                            {{ date($companySettings->date_format ?? 'Y-m-d',
                                            strtotime($invoice->invoice_date)) }}
                                            <br>
                                        </h6>
                                    </div>

                                </div>

                                <hr class="pb-3">

                                <div class="row print-area ml-custom" style="margin-bottom:60px !important;">
                                    <div class="row col-12">
                                        <div class="col-12 table-responsive">
                                            <table class="table custom-table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col" style="color:black; border:1px solid #17a2b8;"
                                                            class="col-3">
                                                            @lang('#')
                                                        </th>
                                                        <th scope="col" style="color:black; border:1px solid #17a2b8;"
                                                            class="col-3">
                                                            @lang('Procedure')
                                                        </th>
                                                        <th scope="col" style="color:black; border:1px solid #17a2b8;"
                                                            class="col-5">
                                                            @lang('Description')
                                                        </th>
                                                        <th scope="col" style="color:black; border:1px solid #17a2b8;"
                                                            class="col-1">
                                                            @lang('Quantity')
                                                        </th>
                                                        <th scope="col" style="color:black; border:1px solid #17a2b8;"
                                                            class="col-1">
                                                            @lang('Price')
                                                        </th>
                                                        <th scope="col" style="color:black; border:1px solid #17a2b8;"
                                                            class="col-2">
                                                            @lang('Sub Total')
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($invoice->invoiceItems as $invoiceItem)
                                                    <tr>
                                                        <td style="border: 1px solid #17a2b8;">
                                                            {{ $loop->iteration }}
                                                        </td>
                                                        @if ($invoiceItem->patient_treatment_plan_procedure_id)
                                                        <td style="border: 1px solid #17a2b8;">
                                                            {{
                                                            $invoiceItem->patienttreatmentplanprocedures->procedure->title
                                                            ?? '-' }}
                                                        </td>
                                                        @else
                                                        <td style="border: 1px solid #17a2b8;">{{ $invoiceItem->title }}
                                                        </td>
                                                        @endif
                                                        <td style="border: 1px solid #17a2b8;">
                                                            {{ $invoiceItem->description }}
                                                        </td>
                                                        <td style="border: 1px solid #17a2b8;">{{ $invoiceItem->quantity }}
                                                        </td>
                                                        <td style="border: 1px solid #17a2b8;">
                                                            {{ number_format($invoiceItem->price) }}
                                                        </td>
                                                        <td style="border: 1px solid #17a2b8;">
                                                            {{ number_format($invoiceItem->total) }}
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>



                                <div class="row ml-custom" style="margin-bottom:60px !important;">
                                    <div class="row col-12">
                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 offset-6">

                                            <div class="table-responsive">
                                                <table class="table">
                                                    <?php
                                                                                                                                                                                if ($invoice->user->patientDetails->insurance) {
                                                                                                                                                                                                                                                ?>
                                                    <tbody>
                                                        <tr>
                                                            <th>@lang('Total Amount')</th>
                                                            <td>{{ number_format($invoice->total) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Cash</th>
                                                            <td>{{ number_format($invoice->paid) }}</td>
                                                        </tr>
                                                        @if ($invoice->discount_percentage != 0)
                                                        <tr>
                                                            <th>@lang('Discount')</th>
                                                            <td>{{ number_format($invoice->total_discount) }}</td>
                                                        </tr>
                                                        @endif

                                                        @if ($invoice->due != 0)
                                                        <tr>
                                                            <th>Receivable from Corporate Client</th>
                                                            <td>{{ number_format($invoice->due) }}</td>
                                                        </tr>
                                                        @endif
                                                    </tbody>
                                                    <?php

                                                                                                                                                                                } else {
                                                                                                                                                                                                                                                ?>
                                                    <tbody>
                                                        <tr>
                                                            <th>@lang('Total Amount')</th>
                                                            <td>{{ number_format($invoice->total) }}</td>
                                                        </tr>
                                                        @if ($invoice->discount_percentage != 0)
                                                        <tr>
                                                            <th>@lang('Discount') ({{ $invoice->discount_percentage }}%)
                                                            </th>
                                                            <td>{{ number_format($invoice->total_discount) }}</td>
                                                        </tr>
                                                        @endif

                                                        <tr>
                                                            <th>@lang('Grand Total')</th>
                                                            <td>{{ number_format($invoice->grand_total) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Paid</th>
                                                            <td>{{ number_format($invoice->paid) }}</td>
                                                        </tr>
                                                        @if ($invoice->due != 0)
                                                        <tr>
                                                            <th>Balance Amount</th>
                                                            <td>{{ number_format($invoice->due) }}</td>
                                                        </tr>
                                                        @endif

                                                    </tbody>
                                                    <?php
                                                                                                                                                                                }
                                                                                                                                                                                                                                            ?>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>




                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="receipt">
                    <!-- Receipt Header -->
                    <div class="receipt__header">
                        <div class="receipt__logo">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="receipt__logo-img">
                        </div>
                        <div class="flex-grow-1 text-center column">

                            <div class="receipt__clinic-name">{{ $applicationSettings[0]['item_name'] }}</div>
                            <div class="receipt__clinic-contact">
                                {{ $applicationSettings[0]['contact'] }}
                            </div>
                            <div class="receipt__clinic-address">{{ $applicationSettings[0]['company_address'] }}</div>
                        </div>
                        <div class="receipt__doctor-info">
                            <div class="receipt__doctor-name">{{ $doctor->name ?? 'N/A' }}</div>
                            <div class="receipt__doctor-qualification">{{$doctor->doctorDetails->specialist}}</div>
                            <div class="receipt__doctor-designation">{{$doctor->doctorDetails->designation}}</div>
                        </div>

                    </div>

                    <!-- Patient Details and Receipt Info Section -->
                    <div class="receipt__details-section">
                        <div class="patient-info">
                            <div class="patient-info__row">
                                <span class="patient-info__label">NAME:</span>
                                <span class="patient-info__value">{{ $patient->name }}</span>
                            </div>
                            <div class="patient-info__row">
                                <span class="patient-info__label">MR#:</span>
                                <span class="patient-info__value">{{ $patientDetail->mrn_number ?? '' }}</span>
                            </div>
                            <div class="patient-info__row">
                                <span class="patient-info__label">PHONE:</span>
                                <span class="patient-info__value">{{ $patient->phone }}</span>
                                {{-- <span class="patient-info__value">{{ $applicationSettings[0]['contact'] }}</span> --}}
                            </div>
                            @if($invoice->user->gender)
                                <div class="patient-info__row">
                                    <span class="patient-info__label">GENDER:</span>
                                    <span class="patient-info__value">{{ $invoice->user->gender ?? '' }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="receipt-meta">
                            <div class="receipt-meta__title">RECEIPT</div>
                            <div class="receipt-meta__detail">RECEIPT ID:{{$invoice->invoice_number}}</div>
                            <div class="receipt-meta__detail">CREATED ON: {{$invoice->invoice_date}}</div>
                            <div class="receipt-meta__detail">PRINTED BY:{{$doctor->name}}</div>
                        </div>
                    </div>

                    <!-- Services and Totals Section -->
                    <div class="receipt__services-section">
                        <div class="services-table">
                            <table class="services-table__table">
                                <thead>
                                    <tr>
                                        <th class="services-table__header-cell">SERVICE/PRODUCT</th>
                                        {{-- <th class="services-table__header-cell">DESCRIPTION</th> --}}
                                        <th class="services-table__header-cell">QUANTITY</th>
                                        <th class="services-table__header-cell">Price</th>
                                        {{-- <th class="services-table__header-cell">SERVICE<br>CHARGES</th> --}}
                                        <th class="services-table__header-cell">SUB<br>TOTAL</th>
                                        <th class="services-table__header-cell">DISCOUNT</th>
                                        <th class="services-table__header-cell">AFTER<br>DISCOUNT</th>
                                        {{-- <th class="services-table__header-cell">Paid</th>
                                        <th class="services-table__header-cell">Due</th> --}}
                                        <th class="services-table__header-cell">SERVICE<br>PROVIDED BY</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)

                                        <tr>
                                            <td class="services-table__cell">{{$item->description}}</td>
                                            {{-- <td class="services-table__cell">N/A</td> --}}
                                            {{-- <td class="services-table__cell">4</td> --}}
                                            <td class="services-table__cell">{{$item->quantity}}</td>
                                            <td class="services-table__cell">{{$item->price}}</td>
                                            <td class="services-table__cell">{{$item->total}}</td>
                                            <td class="services-table__cell">{{$item->discount_amount}}</td>
                                            <td class="services-table__cell">{{$item->total - $item->discount_amount}}</td>
                                            {{-- <td class="services-table__cell">{{$invoice->paid}}</td>
                                            <td class="services-table__cell">{{$item->total - $item->discount_amount}}</td> --}}
                                            <td class="services-table__cell">{{$doctor->name}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- Payment History and Totals Section -->
                    <div class="payment-totals-section">
                        <div class="payment-history">
                            <div class="payment-history__title">PAYMENT HISTORY</div>
                            <table class="payment-history__table">
                                <thead>
                                    <tr>
                                        <th class="payment-history__header-cell">Date</th>
                                        <th class="payment-history__header-cell">AMOUNT</th>
                                        <th class="payment-history__header-cell">PAYMENT MODE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr>
                                            <td class="payment-history__cell">{{ $payment->created_at->format('d-m-y') }}</td>
                                            <td class="payment-history__cell">{{$payment->paid_amount}}</td>
                                            <td class="payment-history__cell">{{$payment->payment_type}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="totals">
                            <div class="totals__row">
                                <span class="totals__label">GROSS TOTAL:</span>
                                <span class="totals__value">{{$invoice->total}}</span>
                            </div>
                            <div class="totals__row">
                                <span class="totals__label">SERVICE DISCOUNT:</span>
                                <span class="totals__value">{{$invoice->total_discount}}</span>
                            </div>
                            {{-- <div class="totals__row">
                                <span class="totals__label">SUB TOTAL:</span>
                                <span class="totals__value">{{$invoice->grand_total}}</span>
                            </div> --}}
                            <div class="totals__row">
                                <span class="totals__label">NET TOTAL:</span>
                                <span class="totals__value">{{$invoice->grand_total}}</span>
                            </div>
                            <div class="totals__row">
                                <span class="totals__label">PAID:</span>
                                <span class="totals__value">{{$invoice->paid}}</span>
                            </div>
                            <div class="totals__row">
                                <span class="totals__label">UNPAID:</span>
                                <span class="totals__value">{{$invoice->due}}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="notes">
                        <div class="notes__title">NOTES:</div>
                        <div class="notes__content"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
@endsection