<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Label Pengiriman - {{ $order->tracking_number }}</title>
    <style>
        @page {
            margin: 0;
            size: 80mm 150mm; /* Adjust length as necessary */
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 5mm;
            width: 70mm; /* 80mm - 10mm padding */
            color: #000;
            background: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 2px 0 0 0;
            font-size: 12px;
        }
        .resi-box {
            text-align: center;
            margin: 10px 0;
        }
        .resi-box svg {
            max-width: 100%;
            height: auto;
        }
        .resi-text {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 5px;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding-bottom: 2px;
            margin-bottom: 5px;
            margin-top: 15px;
        }
        .details {
            font-size: 12px;
            line-height: 1.4;
        }
        .details strong {
            font-size: 13px;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            border-top: 2px dashed #000;
            padding-top: 10px;
        }
        /* Hide everything else and remove margins for printing */
        @media print {
            body {
                width: 100%;
                padding: 0;
            }
        }
    </style>
    <!-- JsBarcode CDN -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>
<body onload="setTimeout(function() { window.print(); }, 500)">

    <div class="header">
        <h1>NORA INDONESIA</h1>
        <p>Label Pengiriman</p>
    </div>

    <div class="resi-box">
        <!-- SVG container for the barcode -->
        <svg id="barcode"></svg>
        <div class="resi-text">{{ $order->tracking_number }}</div>
    </div>

    <div class="section-title">Penerima:</div>
    <div class="details">
        <strong>{{ $order->customer_name }}</strong><br>
        {{ $order->customer_phone }}<br>
        {{ $order->shipping_address }}
    </div>

    <div class="section-title">Detail Pesanan:</div>
    <div class="details">
        No. Pesanan: #NORA-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}<br>
        Tgl: {{ $order->created_at->format('d/m/Y H:i') }}<br>
        <strong>Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
        @if($order->notes)
            <br><em>Catatan: {{ $order->notes }}</em>
        @endif
    </div>

    <div class="footer">
        Terima kasih telah berbelanja di NORA INDONESIA.
    </div>

    <script>
        JsBarcode("#barcode", "{{ $order->tracking_number }}", {
            format: "CODE128",
            width: 2,
            height: 50,
            displayValue: false, // We display the text manually below it
            margin: 0
        });
    </script>

</body>
</html>
