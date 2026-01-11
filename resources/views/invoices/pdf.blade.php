<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            padding: 40px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            background: linear-gradient(135deg, #2563EB 0%, #4F46E5 100%);
            color: white;
            padding: 30px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        .header .company-name {
            font-size: 18px;
            opacity: 0.9;
        }
        .invoice-info {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .invoice-info-row {
            display: table-row;
        }
        .invoice-info-cell {
            display: table-cell;
            width: 50%;
            padding: 10px 0;
            vertical-align: top;
        }
        .invoice-info-cell.right {
            text-align: right;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #6B7280;
            margin-bottom: 8px;
        }
        .customer-box, .status-box {
            background: #F3F4F6;
            padding: 15px;
            border-radius: 6px;
            margin-top: 8px;
        }
        .customer-name {
            font-size: 18px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 5px;
        }
        .customer-info {
            color: #6B7280;
            font-size: 13px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
        }
        .status-paid {
            background: #D1FAE5;
            color: #065F46;
        }
        .status-pending {
            background: #FEF3C7;
            color: #92400E;
        }
        .status-cancelled {
            background: #FEE2E2;
            color: #991B1B;
        }
        .order-details {
            background: #F9FAFB;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 30px;
        }
        .order-details-grid {
            display: table;
            width: 100%;
        }
        .order-details-row {
            display: table-row;
        }
        .order-details-cell {
            display: table-cell;
            width: 25%;
            padding: 8px;
        }
        .order-details-label {
            font-size: 11px;
            color: #6B7280;
            margin-bottom: 3px;
        }
        .order-details-value {
            font-weight: bold;
            color: #111827;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .invoice-table th {
            background: #F3F4F6;
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #374151;
            border-bottom: 2px solid #E5E7EB;
        }
        .invoice-table td {
            padding: 12px;
            border-bottom: 1px solid #E5E7EB;
        }
        .invoice-table .label-cell {
            color: #374151;
        }
        .invoice-table .amount-cell {
            text-align: right;
            font-weight: 600;
        }
        .invoice-table .discount-row td {
            color: #DC2626;
        }
        .invoice-table .tax-row td {
            color: #2563EB;
        }
        .invoice-table .total-row {
            background: #2563EB;
            color: white;
        }
        .invoice-table .total-row td {
            padding: 15px 12px;
            font-size: 16px;
            font-weight: bold;
            border-bottom: none;
        }
        .notes-section {
            background: #FFFBEB;
            border-left: 4px solid #F59E0B;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 30px;
        }
        .notes-title {
            font-weight: bold;
            color: #92400E;
            margin-bottom: 8px;
        }
        .notes-text {
            color: #78350F;
        }
        .footer {
            text-align: center;
            padding-top: 30px;
            border-top: 2px solid #E5E7EB;
            color: #6B7280;
            font-size: 12px;
        }
        .thank-you {
            font-size: 14px;
            font-weight: bold;
            color: #2563EB;
            margin-bottom: 10px;
        }
        .divider {
            height: 2px;
            background: #E5E7EB;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>INVOICE</h1>
            <div class="company-name">Laundry Ukhuwah</div>
        </div>

        <!-- Invoice Info -->
        <div class="invoice-info">
            <div class="invoice-info-row">
                <div class="invoice-info-cell">
                    <div class="section-title">Ditagihkan Kepada:</div>
                    <div class="customer-box">
                        <div class="customer-name">{{ $invoice->customer_name }}</div>
                        @if ($invoice->customer_whatsapp)
                        <div class="customer-info">WhatsApp: +62{{ $invoice->customer_whatsapp }}</div>
                        @endif
                        @if ($invoice->customer && $invoice->customer->email)
                        <div class="customer-info">{{ $invoice->customer->email }}</div>
                        @endif
                    </div>
                </div>
                <div class="invoice-info-cell right">
                    <div class="section-title">Info Invoice:</div>
                    <div class="status-box">
                        <div style="font-size: 12px; color: #6B7280;">No Invoice</div>
                        <div style="font-size: 16px; font-weight: bold; color: #2563EB; margin-bottom: 5px;">
                            {{ $invoice->invoice_number }}
                        </div>
                        <div style="font-size: 12px; color: #6B7280;">Tanggal</div>
                        <div style="font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                            {{ $invoice->created_at->format('d F Y') }}
                        </div>
                        <div>
                            @if ($invoice->status === 'paid')
                            <span class="status-badge status-paid">LUNAS</span>
                            @elseif ($invoice->status === 'pending')
                            <span class="status-badge status-pending">PENDING</span>
                            @else
                            <span class="status-badge status-cancelled">DIBATALKAN</span>
                            @endif
                        </div>
                        @if ($invoice->paid_at)
                        <div style="font-size: 11px; color: #6B7280; margin-top: 8px;">
                            Dibayar: {{ $invoice->paid_at->format('d/m/Y H:i') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Details -->
        @if ($invoice->order)
        <div class="section-title">Detail Layanan:</div>
        <div class="order-details">
            <div class="order-details-grid">
                <div class="order-details-row">
                    <div class="order-details-cell">
                        <div class="order-details-label">Layanan</div>
                        <div class="order-details-value">{{ $invoice->order->layanan }}</div>
                    </div>
                    @if ($invoice->order->berat)
                    <div class="order-details-cell">
                        <div class="order-details-label">Berat</div>
                        <div class="order-details-value">{{ $invoice->order->berat }} kg</div>
                    </div>
                    @endif
                    @if ($invoice->order->jumlah_pakaian)
                    <div class="order-details-cell">
                        <div class="order-details-label">Jumlah</div>
                        <div class="order-details-value">{{ $invoice->order->jumlah_pakaian }} pcs</div>
                    </div>
                    @endif
                    <div class="order-details-cell">
                        <div class="order-details-label">Order</div>
                        <div class="order-details-value">{{ $invoice->order->invoice_number ?? '#'.$invoice->order_id }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Invoice Breakdown -->
        <div class="section-title">Rincian Pembayaran:</div>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="label-cell">Subtotal</td>
                    <td class="amount-cell">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                </tr>
                @if ($invoice->discount > 0)
                <tr class="discount-row">
                    <td class="label-cell">Diskon</td>
                    <td class="amount-cell">- Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if ($invoice->tax > 0)
                <tr class="tax-row">
                    <td class="label-cell">Pajak / Biaya Tambahan</td>
                    <td class="amount-cell">+ Rp {{ number_format($invoice->tax, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td>TOTAL</td>
                    <td style="text-align: right;">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Notes -->
        @if ($invoice->notes)
        <div class="notes-section">
            <div class="notes-title">Catatan:</div>
            <div class="notes-text">{{ $invoice->notes }}</div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">Terima Kasih Atas Kepercayaan Anda!</div>
            <div>Invoice ini digenerate secara otomatis oleh sistem Laundry Ukhuwah</div>
            <div style="margin-top: 5px;">Untuk pertanyaan lebih lanjut, silakan hubungi kami</div>
        </div>
    </div>
</body>
</html>
