<!DOCTYPE html>
<html>

<head>
    <title>Laporan Penjualan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        /* HEADER */
        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .logo {
            float: left;
            width: 15%;
        }

        .company {
            float: left;
            width: 85%;
            padding-top: 10px;
        }

        .company h2 {
            margin: 0;
            font-size: 18px;
            letter-spacing: 1px;
        }

        .company p {
            margin: 2px 0;
            font-size: 12px;
            color: #666;
        }

        .title {
            text-align: center;
            margin-top: 15px;
        }

        .title h3 {
            margin: 0;
            font-size: 16px;
            letter-spacing: 2px;
        }

        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 10px 0 20px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th {
            background: #f5f6fa;
            color: #333;
            text-align: left;
            padding: 10px;
            font-size: 11px;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        /* TRANSACTION HEADER */
        .sale-header {
            background: #fafafa;
            padding: 8px;
            font-weight: bold;
            font-size: 11px;
        }

        .total {
            font-weight: bold;
            background: #f9f9f9;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">

        <div class="logo">
            <img src="{{ public_path('images/logo2.png') }}" style="width: 70px;">
        </div>

        <div class="company">
            <h2>KOPERASI BUMDES</h2>
            <p>Sistem Laporan Penjualan Terintegrasi</p>
        </div>

        <div style="clear: both;"></div>

        <div class="title">
            <h3>LAPORAN PENJUALAN</h3>
        </div>

        <hr>
    </div>

    <!-- CONTENT -->
    @foreach ($sales as $sale)
        <table>

            <tr>
                <td colspan="4" class="sale-header">
                    Kode: {{ $sale->kode_penjualan }} |
                    Tanggal: {{ $sale->tanggal }} |
                    Unit: {{ $sale->unitUsaha->nama_usaha ?? '-' }} |
                    User: {{ $sale->user->name ?? '-' }}
                </td>
            </tr>

            <tr>
                <th>Produk</th>
                <th class="center">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>

            @foreach ($sale->details as $detail)
                <tr>
                    <td>{{ $detail->product->nama_produk ?? '-' }}</td>
                    <td class="center">{{ $detail->qty }}</td>
                    <td class="right">{{ number_format($detail->harga) }}</td>
                    <td class="right">{{ number_format($detail->subtotal) }}</td>
                </tr>
            @endforeach

            <tr class="total">
                <td colspan="3" class="right">Total</td>
                <td class="right">{{ number_format($sale->total) }}</td>
            </tr>

            <tr>
                <td colspan="4" class="right">
                    Status: {{ $sale->status }}
                </td>
            </tr>

        </table>
    @endforeach

</body>

</html>
