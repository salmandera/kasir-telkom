<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk: {{ $transaction->invoice_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .receipt {
            width: 80mm;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 10px;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .receipt-header h1 {
            font-size: 18px;
            margin: 5px 0;
        }
        .receipt-header p {
            font-size: 12px;
            margin: 5px 0;
        }
        .receipt-body {
            margin-bottom: 20px;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 10px;
            border-top: 1px dashed #ddd;
            border-bottom: 1px dashed #ddd;
            padding: 5px 0;
        }
        table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 3px 0;
        }
        .text-right {
            text-align: right;
        }
        .totals {
            margin-top: 10px;
            border-top: 1px dashed #ddd;
            padding-top: 5px;
        }
        .receipt-footer {
            text-align: center;
            font-size: 12px;
            margin-top: 20px;
            border-top: 1px dashed #ddd;
            padding-top: 10px;
        }
        .print-button {
            text-align: center;
            margin: 20px 0;
        }
        .print-button button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        @media print {
            body {
                background-color: white;
            }
            .receipt {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h1>S-Kasir</h1>
            <p>Tokoh Kita Bersama</p>
            <p>Jl. Kebebasan 123, Makassar</p>
            <p>Telp: (123) 456-7890</p>
        </div>

        <div class="receipt-body">
            <div class="invoice-info">
                <div>
                    <div><strong>Invoice:</strong> {{ $transaction->invoice_number }}</div>
                    <div><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div>
                    <div><strong>Kasir:</strong> {{ $transaction->user->name }}</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->details as $detail)
                    <tr>
                        <td>{{ $detail->product->name }}</td>
                        <td class="text-right">{{ $detail->quantity }}</td>
                        <td class="text-right">{{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="totals">
                <table>
                    <tr>
                        <td><strong>Total:</strong></td>
                        <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Bayar:</strong></td>
                        <td class="text-right">Rp {{ number_format($transaction->cash, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kembalian:</strong></td>
                        <td class="text-right">Rp {{ number_format($transaction->change, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            @if($transaction->note)
            <div style="margin-top: 10px; font-size: 12px;">
                <strong>Catatan:</strong> {{ $transaction->note }}
            </div>
            @endif
        </div>

        <div class="receipt-footer">
            <p>Terima kasih atas pembelian Anda!</p>
            <p>Silakan datang kembali</p>
        </div>
    </div>

    <div class="print-button">
        <button onclick="window.print()">Cetak Struk</button>
    </div>

    <script>
        window.onload = function() {
            // Cetak otomatis saat halaman dimuat
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
