{{--
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental Receipt - Ali Ahmed Dental Associates</title> --}}
    {{-- @extends('layouts.layout') --}}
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
            max-width: 800px;
            margin: 0 auto;
            border: var(--border-width) var(--border-style) hsla(0, 0%, 20%, 0.05);
            background-color: var(--color-background);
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
            margin: 0 var(--spacing-md);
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

        .receipt__doctor-info {
            padding-right: var(--spacing-lg);
        }

        .receipt__doctor-name {
            font-size: var(--font-size-lg);
            font-weight: var(--font-weight-bold);
            margin-bottom: var(--spacing-xs);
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
            padding: var(--spacing-xs) var(--spacing-md);
        }

        .patient-info__value {
            font-size: var(--font-size-sm);
            padding: var(--spacing-xs) var(--spacing-sm);
        }

        /* Block: Receipt Meta */
        .receipt-meta {
            flex: 1;
            padding: var(--spacing-md);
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
            background-color: var(--color-gray-light);
        }

        .services-table__cell {
            border: var(--border-width) var(--border-style) var(--color-border-light);
            padding: var(--spacing-sm);
            font-size: var(--font-size-sm);
            min-height: 30px;
        }

        /* Block: Totals */
        .totals {
            flex: 0.8;
            padding: var(--spacing-md);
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
            background-color: var(--color-gray-light);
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
        }

        .notes__content {
            padding: var(--spacing-md);
            min-height: 150px;
        }

        /* Responsive adjustments */
        /* @media (max-width: 768px) {
            .receipt__header {
                flex-direction: column;
                text-align: center;
                padding: var(--spacing-md) 0;
            }

            .receipt__logo {
                margin-bottom: var(--spacing-sm);
            }

            .receipt__doctor-info {
                padding: var(--spacing-md) 0;
                text-align: center;
            }

            .receipt__details-section,
            .receipt__services-section,
            .payment-totals-section {
                flex-direction: column;
            }

            .patient-info,
            .services-table,
            .payment-history {
                border-right: none;
                border-bottom: var(--border-width) var(--border-style) var(--color-border-light);
            }
        } */
    </style>
    {{--
</head> --}}
{{-- @section('content')
@extends('layouts.layout') --}}

{{--

<body> --}}
   
    <div class="receipt">
        <!-- Receipt Header -->
        <div class="receipt__header">
            <div class="receipt__logo">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="receipt__logo-img">
            </div>
            <div class="receipt__clinic-name">{{ $settings['general.company_name'] }}</div>
            <div class="receipt__doctor-info">
                <div class="receipt__doctor-name">{{ $doctor->name ?? 'N/A' }}</div>
                <div class="receipt__doctor-designation">{{$doctor->designation}}</div>
                <div class="receipt__doctor-qualification">{{$doctor->specialist}}</div>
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
                </div>
                <div class="patient-info__row">
                    <span class="patient-info__label">GENDER:</span>
                    <span class="patient-info__value">{{ $invoice->user->gender ?? '' }}</span>
                </div>
            </div>

            <div class="receipt-meta">
                <div class="receipt-meta__title">RECEIPT</div>
                <div class="receipt-meta__detail">RECEIPT ID:{{$invoice->invoice_number}}</div>
                <div class="receipt-meta__detail">CREATED ON: {{$invoice->created_at}}</div>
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
                            <th class="services-table__header-cell">Paid</th>
                            <th class="services-table__header-cell">Due</th>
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
                                <td class="services-table__cell">{{$invoice->total_discount}}</td>
                                <td class="services-table__cell">{{$invoice->grand_total}}</td>
                                <td class="services-table__cell">{{$invoice->paid}}</td>
                                <td class="services-table__cell">{{$invoice->due}}</td>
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
                    <span class="totals__value">{{$item->total}}</span>
                </div>
                <div class="totals__row">
                    <span class="totals__label">SERVICE DISCOUNT:</span>
                    <span class="totals__value">{{$invoice->total_discount}}</span>
                </div>
                <div class="totals__row">
                    <span class="totals__label">SUB TOTAL:</span>
                    <span class="totals__value">{{$invoice->grand_total}}</span>
                </div>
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
    {{--
</body> --}}

{{-- @include('layouts.delete_modal')
@endsection --}}

{{--

</html> --}}
