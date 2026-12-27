<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->id }}</title>
    
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #222222; font-size: 13px; }
        .header { background: #111111; color: #ffffff; padding: 20px; border-bottom: 5px solid #ee4e34; }
        .header h1 { margin: 0; font-size: 26px; }
        .red { color: #ee4e34; }
        .muted { color: #777777; }
        table { width: 100%; border-collapse: collapse; }
        .details td { padding: 4px 0; vertical-align: top; }
        .items { margin-top: 25px; }
        .items th { background: #ee4e34; color: #ffffff; text-align: left; padding: 8px; }
        .items td { padding: 8px; border-bottom: 1px solid #dddddd; }
        .right, .items th.right { text-align: right; }
        .total td { font-size: 16px; font-weight: bold; border-bottom: none; }
        .footer { margin-top: 40px; text-align: center; font-size: 11px; color: #777777; }
    </style>
</head>
<body>

    <div class="header">
        <table>
            <tr>
                <td><h1>Brutal <span class="red">Bikes</span></h1></td>
                <td class="right">
                    <strong>INVOICE #{{ $order->id }}</strong><br>
                    {{ $order->created_at->format('d/m/Y') }}
                </td>
            </tr>
        </table>
    </div>

    <table class="details" style="margin-top: 20px;">
        <tr>
            <td>
                <span class="muted">Billed to</span><br>
                <strong>{{ $order->customer_name }}</strong><br>
                {{ $order->email }}
            </td>
            <td class="right">
                <span class="muted">From</span><br>
                <strong>Brutal Bikes</strong><br>
                Malta
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Motorcycle</th>
                <th>Category</th>
                <th class="right">Price</th>
                <th class="right">Qty</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->motorcycle->name }}</td>
                <td>{{ $order->motorcycle->category->name }}</td>
                
                <td class="right">€{{ number_format($order->total_price / $order->quantity, 2) }}</td>
                <td class="right">{{ $order->quantity }}</td>
                <td class="right">€{{ number_format($order->total_price, 2) }}</td>
            </tr>
            <tr class="total">
                <td colspan="4" class="right">Total</td>
                <td class="right red">€{{ number_format($order->total_price, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <p class="footer">Thank you for choosing Brutal Bikes. This is an order request, so we will contact you to arrange payment and delivery.</p>

</body>
</html>