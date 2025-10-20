{{-- @extends('layouts.layout') --}}
<style>
    body {
        font-family: Arial, sans-serif;
    }

    .table td,
    .table th {
        padding: 0.5rem 0.6rem !important;
        border: 1px solid #000 !important;
        vertical-align: middle;
    }

    .table th {
        font-size: 18px;
        font-weight: bold;
        background-color: #d3d3d3;
        color: #000;
        text-align: center;
    }

    .table td {
        font-size: 17px;
        text-align: center;
    }

    .clinic-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .clinic-header h4 {
        font-size: 20px;
        font-weight: bold;
        margin: 0 0 2px 0;
    }

    .clinic-header p {
        font-size: 16px;
        margin: 0.5px 0;
    }

    .patient-info {
        margin-bottom: 8px;
    }

    .patient-info table {
        width: 100%;
        border-collapse: collapse;
        font-size: 17px !important;
    }

    .patient-info td {
        padding: 6px 6px;
        vertical-align: top;
        width: 33.33%;
    }

    .patient-info strong {
        font-weight: bold;
    }

    .mt-custom {
        margin-top: 10px !important;
    }

    .ml-custom {
        margin-left: 12px !important;
    }

    table {
        border-collapse: collapse !important;
        border-spacing: 0 !important;
    }

    .amount-words {
        font-size: 16px;
        font-style: italic;
        margin: 4px 0;
        text-align: right;
    }

    .summary-table {
        width: 30%;
        float: right;
        margin-right: 12px;
    }

    .summary-table th,
    .summary-table td {
        border: none !important;
        padding: 6px 6px !important;
        font-size: 15px;
    }

    .summary-table th {
        text-align: left;
        font-weight: bold;
    }

    .summary-table td {
        text-align: right;
    }

    .card-header {
        padding: 0.3rem 0.6rem;
    }

    .card-title {
        font-size: 1rem;
    }

    .card-tools .btn {
        font-size: 0.8rem;
        padding: 0.2rem 0.4rem;
    }

    hr {
        border-top: 1px solid #000;
        margin: 6px 0;
    }

    .invoice {
        max-width: 900px;
        margin: 0 auto;
        padding: 10px;
    }

    .service-table {
        width: 100%;
        margin-bottom: 15px;
    }

    .service-table th:nth-child(1),
    .service-table td:nth-child(1) {
        width: 50%;
        text-align: left;
        padding-left: 8px !important;
    }

    .service-table th:nth-child(2),
    .service-table td:nth-child(2),
    .service-table th:nth-child(3),
    .service-table td:nth-child(3),
    .service-table th:nth-child(4),
    .service-table td:nth-child(4),
    .service-table th:nth-child(5),
    .service-table td:nth-child(5) {
        width: 12.5%;
    }

    @media only screen and (max-width: 480px) {
        .contact-container {
            width: 95%;
            padding: 10px;
            font-size: 14px;
        }

        h1 {
            font-size: 18px;
            text-align: center;
        }
    }

    /* ========== Mobile (481px - 767px) ========== */
    @media only screen and (min-width: 481px) and (max-width: 767px) {
        .contact-container {
            width: 90%;
            padding: 15px;
            font-size: 15px;
        }
    }

    /* ========== Tablet (768px - 1024px) ========== */
    @media only screen and (min-width: 768px) and (max-width: 1024px) {
        .contact-container {
            width: 85%;
            padding: 20px;
        }
    }

    /* ========== Small Desktop (1025px - 1280px) ========== */
    @media only screen and (min-width: 1025px) and (max-width: 1280px) {
        .contact-container {
            width: 75%;
        }
    }

    /* ========== Large Desktop (1281px and above) ========== */
    @media only screen and (min-width: 1281px) {
        .contact-container {
            width: 70%;
        }
    }
</style>
{{-- @section('content') --}}
<?php
function numberToWords($number)
{
    if (!is_numeric($number) || $number < 0) {
        return 'Invalid Amount';
    }

    $number = floor($number);
    if ($number == 0) {
        return 'Zero Rupees';
    }

    $ones = [
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
    ];
    $tens = [
        2 => 'Twenty',
        3 => 'Thirty',
        4 => 'Forty',
        5 => 'Fifty',
        6 => 'Sixty',
        7 => 'Seventy',
        8 => 'Eighty',
        9 => 'Ninety',
    ];
    $thousands = [
        0 => '',
        1 => 'Thousand',
        2 => 'Million',
        3 => 'Billion',
        4 => 'Trillion',
    ];

    $words = '';
    $group = 0;

    while ($number > 0) {
        $n = $number % 1000;
        if ($n != 0) {
            $temp = '';
            $hundreds = floor($n / 100);
            $n = $n % 100;

            if ($hundreds != 0) {
                $temp .= $ones[$hundreds] . ' Hundred';
                if ($n > 0) {
                    $temp .= ' and ';
                }
            }

            if ($n < 20) {
                $temp .= $ones[$n];
            } else {
                $temp .= $tens[floor($n / 10)];
                if ($n % 10 != 0) {
                    $temp .= ' ' . $ones[$n % 10];
                }
            }

            if ($temp != '') {
                $temp = trim($temp) . ' ' . $thousands[$group];
                $words = trim($temp) . ($words ? ' ' . $words : '');
            }
        }
        $number = floor($number / 1000);
        $group++;
    }

    return ucfirst(trim($words)) . ' Rupees';
}

$amountInWords = numberToWords($invoice->grand_total);
                                                                                    ?>

<section class="content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
            </div>
            {{-- <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('invoices.index') }}">@lang('Invoice')</a>
                    </li>
                    <li class="breadcrumb-item active">@lang('Invoice Info')</li>
                </ol>
            </div> --}}
        </div>
    </div>
</section>
<div class="row">
    <div class="col-12">
        <div class="card">
            {{-- <div class="card-header bg-info">
                <h3 class="card-title">@lang('Invoice Info')</h3>
                <div class="card-tools">
                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-info">@lang('Edit')</a>
                    <button id="doPrint" class="btn btn-default"><i class="fas fa-print"></i> Print</button>
                </div>
            </div> --}}
            <div id="print-area" class="card-body">
                <div class="row mt-custom">
                    <div class="col-12">
                        <div class="invoice">
                            <div class="clinic-header">
                                <h4>{{ $settings['general.company_name'] ?? 'Company Name' }}</h4>
                                <p>{{ $settings['general.company_address'] ?? 'Company Address' }}</p>
                                <p>{{ $settings['general.company_phone'] ?? 'Phone Number' }}</p>
                            </div>
                            <div class="patient-info">
                                <table>
                                    <tr>
                                        <td><strong>Name:</strong> {{ $patient->name }}</td>
                                        <td><strong>MR#:</strong> {{ $patientDetail->mrn_number ?? '' }}
                                        </td>
                                        <td><strong>Phone:</strong> {{ $patient->phone }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Address:</strong> {{ $patient->address ?? '' }}</td>
                                        <td><strong>Age/Gender:</strong> {{ $patient->age ?? '' }} /
                                            {{ $invoice->user->gender ?? '' }}
                                        </td>
                                        <td><strong>Date:</strong>
                                            {{ date('d/m/Y - h:i A', strtotime($invoice->invoice_date)) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Registration Date:</strong>
                                            {{ date('d/m/Y', strtotime($patient->created_at)) }}
                                        </td>
                                        <td><strong>Invoice#:</strong>
                                            {{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td><strong>Doctor's Name:</strong> {{ $doctor->name ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <hr>
                            <div class="row print-area ml-custom" style="margin-left:0 !important;">
                                <div class="col-12 table-responsive">
                                    <table class="table custom-table service-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">@lang('Description')</th>
                                                <th scope="col">@lang('Rate')</th>
                                                <th scope="col">@lang('Quantity')</th>
                                                <th scope="col">@lang('Amount')</th>
                                                <th scope="col">@lang('Total')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- @foreach ($items as $invoiceItem)
                                            <tr>
                                                <td style="text-align: left;">
                                                    {{ $invoiceItem->title ??
                                                    ($invoiceItem->patienttreatmentplanprocedures->procedure->title ??
                                                    '-') }}
                                                </td>
                                                <td>
                                                    {{ number_format($invoiceItem->price, 2) }}
                                                </td>
                                                <td>
                                                    {{ $invoiceItem->quantity }}
                                                </td>
                                                <td>
                                                    {{ number_format($invoiceItem->price * $invoiceItem->quantity, 2) }}
                                                </td>
                                                <td>
                                                    {{ number_format($invoiceItem->total, 2) }}
                                                </td>
                                            </tr>
                                            @endforeach --}}
                                            @foreach ($items as $invoiceItem)
                                                <tr>
                                                    <td style="text-align: left;">
                                                        {{ $invoiceItem->description ?? ($invoiceItem->patienttreatmentplanprocedures->procedure->description ?? '-') }}
                                                    </td>
                                                    <td>
                                                        {{ number_format($invoiceItem->price, 2) }}
                                                    </td>
                                                    <td>
                                                        {{ $invoiceItem->quantity }}
                                                    </td>
                                                    <td>
                                                        {{ number_format($invoiceItem->price * $invoiceItem->quantity, 2) }}
                                                    </td>
                                                    <td>
                                                        {{ number_format($invoiceItem->total, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            {{-- <div class="row ml-custom ">
                                <div class="col-12">
                                    <table class="table summary-table">
                                        <tbody>
                                            <tr>
                                                <th>@lang('Sub - Total')</th>
                                                <td>Rs. {{ number_format($invoice->total, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th>@lang('Grand Total')</th>
                                                <td>Rs. {{ number_format($invoice->grand_total, 2) }}/-</td>
                                            </tr>
                                            <tr>
                                                <th>@lang('Paid Amount')</th>
                                                <td>Rs. {{ number_format($invoice->paid, 2) }}/-</td>
                                            </tr>
                                            @if ($invoice->due != 0)
                                            <tr>
                                                <th>@lang('Balance Amount')</th>
                                                <td>Rs. {{ number_format($invoice->due, 2) }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                    <div class="amount-words">
                                        <strong>Amount in Words:</strong> {{ $amountInWords }}
                                    </div>
                                    <p style="text-align: right; font-size: 13px; margin: 2px 0;">
                                        <strong>Payment Mode:</strong> {{ $invoice->payment_mode ?? 'Cash' }}
                                    </p>
                                    <p style="text-align: right; font-size: 13px; margin: 2px 0;">
                                        <strong>Recorded By:</strong> {{ $invoice->recorded_by ?? 'N/A' }}
                                    </p>
                                </div>
                            </div> --}}
                            <div class="row justify-content-end mt-3">
                                <div class="col-md-5 " style="margin-left: 10px;">
                                    <table class="table summary-table" style="width: 100%;">
                                        <tbody style="margin-left: 20px;">
                                            <tr>
                                                <th style="text-align: left;  background-color: #d3d3d3;">
                                                    @lang('Sub - Total')
                                                </th>
                                                <td style="text-align: right; ">Rs.
                                                    {{ number_format($invoice->total, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="text-align: left; background-color: #d3d3d3;">
                                                    @lang('Grand Total')
                                                </th>
                                                <td style="text-align: right; ">Rs.
                                                    {{ number_format($invoice->grand_total, 2) }}/-
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="text-align: left; background-color: #d3d3d3;">
                                                    @lang('Paid Amount')
                                                </th>
                                                <td style="text-align: right;">Rs.
                                                    {{ number_format($invoice->paid, 2) }}/-
                                                </td>
                                            </tr>
                                            @if ($invoice->due != 0)
                                                <tr>
                                                    <th style="text-align: left; background-color: #d3d3d3;">
                                                        @lang('Balance Amount')
                                                    </th>
                                                    <td style="text-align: right;">Rs.
                                                        {{ number_format($invoice->due, 2) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>

                                    <div class="amount-words"
                                        style="text-align: right; font-size: 15px; font-style: italic; margin-top: 5px;">
                                        <strong>Amount in Words:</strong> {{ $amountInWords }}
                                    </div>

                                    <p style="text-align: right; font-size: 13px; margin: 4px 0;">
                                        <strong>Payment Mode:</strong> {{ $invoice->payment_mode ?? 'Cash' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- @endsection --}}