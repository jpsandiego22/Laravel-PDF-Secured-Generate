<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .invoice { border: 1px solid #ccc; padding: 20px; width: 500px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="invoice">
        <h2>Invoice #{{ $invoice->id }}</h2>
        <p>Customer: {{ $invoice->customer_name }}</p>
        <p>Total: ${{ number_format($invoice->total,2) }}</p>
    </div>
</body>
</html>