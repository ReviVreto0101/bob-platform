<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .invoice-container {
            max-width: 700px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header img {
            width: 50px;
        }

        .header .invoice-info {
            text-align: right;
        }

        .header h2 {
            color: red;
            margin: 0;
        }

        .info,
        .billing,
        .shipping,
        .payment {
            margin-top: 20px;
        }

        .info p,
        .billing p,
        .shipping p,
        .payment p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f9f9f9;
        }

        .total {
            text-align: right;
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }

        .header .logo {
            color: black;
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="header">
            <h2 class="logo">
                <strong>BOB</strong>
            </h2>
            <div class="invoice-info">
                <h3>Invoice</h3>
                <p><strong>No {{ $data['invoice_number'] }}</strong></p>
                <p><strong></strong></p>
            </div>
        </div>
        <div class="info">
            <p>{{ $data->beach->name }}</p>
            <p>{{ $data->beach->business->email }}</p>
            <p>{{ $data->beach->address }}</p>

        </div>
        <table>
            <tr>

                <th>Rezervations Number</th>
                <th>Rezervations Total Price</th>
                <th>Commission</th>
                <th>Price</th>

            </tr>
            <tr>

                <td> {{ $data['reservation_count'] }} </td>
                <td>{{ number_format($data['total_price'], 2) }} {{ config('app.currency_code') }}</td>
                <td>{{ $data['commission_rate'] }} % </td>
                <td>{{ number_format($data['commission_price'], 2) }} {{ config('app.currency_code') }} </td>

            </tr>

        </table>
        <div class="total">
            <p><strong>Subtotal:</strong> {{ number_format($data['commission_price'], 2) }}
                {{ config('app.currency_code') }}</p>

            <p><strong>Grand Total:</strong> <b>{{ number_format($data['commission_price'], 2) }}
                    {{ config('app.currency_code') }}</b></p>
        </div>
        {{--  <div class="billing">
            <p><strong>BILLING INFORMATION</strong></p>
            <p>Philip Brooks</p>
            <p>Public Wales, Somewhere</p>
            <p>New York, NY 4468, United States</p>
            <p>T: 202-555-0133</p>
        </div>  --}}
        {{--  <div class="shipping">
            <p><strong>SHIPPING INFORMATION</strong></p>
            <p>Sup Inc</p>
            <p>Another Place, Somewhere</p>
            <p>New York, NY 4468, United States</p>
            <p>T: 202-555-0171</p>
        </div>  --}}
        {{--  <div class="payment">
            <p><strong>PAYMENT METHOD</strong></p>
            <p>Credit Card</p>
            <p>Credit Card Type: Visa</p>
            <p>Worldpay Transaction ID: <span style="color: red;">4185939336</span></p>
        </div>  --}}
        <div class="footer">
            <p><strong>BOB.al</strong></p>
        </div>
    </div>
</body>

</html>
