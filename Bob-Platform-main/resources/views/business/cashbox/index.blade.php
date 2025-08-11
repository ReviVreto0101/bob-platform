@extends('business.layouts.master') @section('content')
    <div class="tabs">
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-earnings-tab" data-bs-toggle="pill" data-bs-target="#pills-earnings"
                    type="button" role="tab" aria-controls="pills-earnings"
                    aria-selected="true">@lang('General profits')</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-bills-tab" data-bs-toggle="pill" data-bs-target="#pills-bills"
                    type="button" role="tab" aria-controls="pills-bills"
                    aria-selected="false">@lang('Invoices')</button>
            </li>
        </ul>
        <hr>
    </div>
    <div class="cashbox">
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-earnings" role="tabpanel" aria-labelledby="pills-earnings-tab">
                <div class="chart-section">
                    {{--  <select id="month-select">
                        <option value="June">@lang('June 2024')</option>
                    </select>  --}}
                    <h3>@lang('Monthly Earnings Report')</h3>
                    <span>{{ now()->format('F Y') }}</span>
                    <h1>{{ $totalCash }} {{ config('app.currency_code') }}</h1>
                    <canvas id="lineChart"></canvas>
                </div>
                <div class="payment-info">
                    <h3>@lang('Payment Information')</h3>
                    <div class="payment-tabs">
                        <p>@lang('Bank Transfer')</p>
                        <p>@lang('Cash Payment')</p>
                    </div>
                    <hr>
                    <div class="all-bank-details">
                        <div class="bank-details">
                            <p>@lang('Raiffeisen Bank SWIFT: AAL475254')</p>
                            <p>@lang('Account Number: 025132983')</p>
                            <p>@lang('ACCOUNT HOLDER: BOBPlatform')</p>
                            <p>@lang('IBAN: AL77DEU027732983')</p>
                        </div>
                        <button class="change-method-btn">@lang('Change Payment Method')</button>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="pills-bills" role="tabpanel" aria-labelledby="pills-bills-tab">
                <div class="invoice-section">
                    <h2>@lang('Invoices')</h2>
                    <p>@lang('Beach Name')</p>
                    <h3>{{ $beach->name }}</h3>
                    <hr>
                    <div class="invoice-table desktop">
                        <table>
                            <thead>
                                <tr>
                                    <th>@lang('Invoice Number')</th>
                                    <th>@lang('Total Reservation')</th>
                                    <th>@lang('Total Price')</th>
                                    <th>@lang('Commission Price')</th>
                                    <th>@lang('Created At')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>

                            </thead>

                            <tbody>
                                @forelse ($invoices as $item)
                                    <tr>

                                        <td>
                                            <strong>{{ $item->invoice_number }}</strong>
                                        </td>
                                        <td>{{ $item->reservation_count }}</td>
                                        <td>{{ $item->total_price }} {{ config('app.currency_code') }}</td>
                                        <td>{{ $item->commission_price }} {{ config('app.currency_code') }}</td>
                                        <td>{{ $item->created_at->format('d-m-Y') }} </td>
                                        <td>@php echo $item->statusBadge();@endphp </td>
                                        <td>
                                            <a href="{{ route('business.invoice', $item->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="las  la-file-pdf"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <p class="no-invoices">@lang('No other previous invoices')</p>
                                @endforelse


                            </tbody>
                        </table>

                    </div>
                    <div class="invoice-table mobile">
                        <table>
                            <thead>
                                <tr>
                                    <th>@lang('Document')</th>
                                    <th>@lang('Actions')</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>@lang('Invoice May 2024')</strong></td>
                                    <td><button class="pay-now">@lang('Pay Now')</button></td>
                                </tr>
                                <tr>
                                    <td><strong>@lang('Invoice April 2024')</strong></td>
                                    <td><button class="paid-invoice">@lang('Invoice Paid')</button></td>
                                </tr>
                            </tbody>
                        </table>
                        <p class="no-invoices">@lang('No other previous invoices')</p>
                    </div>
                </div>
                <div class="payment-info">
                    <h3>@lang('Payment Information')</h3>
                    <div class="payment-tabs">
                        <p>@lang('Bank Transfer')</p>
                        <p>@lang('Cash Payment')</p>
                    </div>
                    <hr>
                    <div class="all-bank-details">
                        <div class="bank-details">
                            <p>@lang('Raiffeisen Bank SWIFT: AAL475254')</p>
                            <p>@lang('Account Number: 025132983')</p>
                            <p>@lang('ACCOUNT HOLDER: BOBPlatform')</p>
                            <p>@lang('IBAN: AL77DEU027732983')</p>
                        </div>
                        <button class="change-method-btn">@lang('Update Account')</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection @section('scripts')
    <script>
        const ctx = document.getElementById('lineChart').getContext('2d');
        const lineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Fitimet',
                    data: [100, 200, 300, 400, 250, 500, 450, 300, 400, 200, 300, 450],
                    fill: true,
                    backgroundColor: 'rgba(0, 255, 255, 0.2)',
                    borderColor: 'rgba(0, 255, 255, 1)',
                    tension: 0.3 // Smoothing curve
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true // Disables y-axis grid lines
                        }
                    },
                    x: {
                        grid: {
                            display: false // You can also disable x-axis grid lines if needed
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // Hide the legend
                    }
                }
            }
        });
    </script>
@endsection
