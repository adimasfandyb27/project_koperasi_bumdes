<!DOCTYPE html>

<html>

<head>
    <meta charset="utf-8">
    <title>Detail Penjualan</title>

    ```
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
            color: #1f2937;
        }

        .company p {
            margin: 2px 0;
            color: #666;
            font-size: 12px;
        }

        .title {
            text-align: center;
            margin-top: 15px;
        }

        .title h3 {
            margin: 0;
            font-size: 16px;
            letter-spacing: 2px;
            color: #2563eb;
        }

        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 12px 0 20px;
        }

        /* INFO */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .info-table td {
            border: none;
            padding: 6px;
        }

        .label {
            width: 170px;
            color: #666;
        }

        .value {
            font-weight: bold;
        }

        /* DETAIL TABLE */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .detail-table th {
            background: #f3f4f6;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .detail-table td {
            border: 1px solid #eee;
            padding: 8px;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        /* TOTAL */
        .summary {
            margin-top: 20px;
            width: 40%;
            float: right;
        }

        .summary table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .grand-total {
            font-size: 14px;
            font-weight: bold;
            background: #eff6ff;
            color: #1d4ed8;
        }

        /* FOOTER */
        .footer {
            margin-top: 70px;
            text-align: right;
        }

        .footer p {
            margin: 4px 0;
        }
    </style>
    ```

</head>

<body>

    ```
    <!-- HEADER -->
    <div class="header">

        <div class="logo">
            <img src="{{ public_path('images/logo2.png') }}" style="width:80px;">
        </div>

        <div class="company">
            <h2>KOPERASI BUMDES</h2>
            <p>Sistem Manajemen Penjualan Terintegrasi</p>
        </div>

        <div style="clear: both;"></div>

        <div class="title">
            <h3>DETAIL PENJUALAN</h3>
        </div>

        <hr>

    </div>

    <!-- INFORMASI PENJUALAN -->
    <table class="info-table">

        <tr>
            <td class="label">Kode Penjualan</td>
            <td class="value">
                : {{ $sale->kode_penjualan }}
            </td>

            <td class="label">Tanggal</td>
            <td class="value">
                : {{ \Carbon\Carbon::parse($sale->tanggal)->format('d-m-Y') }}
            </td>
        </tr>

        <tr>
            <td class="label">Unit Usaha</td>
            <td class="value">
                : {{ $sale->unitUsaha->nama_usaha ?? '-' }}
            </td>

            <td class="label">User</td>
            <td class="value">
                : {{ $sale->user->name ?? '-' }}
            </td>
        </tr>

        <tr>
            <td class="label">Status</td>
            <td class="value">
                : {{ strtoupper($sale->status) }}
            </td>

            <td></td>
            <td></td>
        </tr>

    </table>

    <!-- DETAIL PRODUK -->
    <table class="detail-table">

        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Produk</th>
                <th width="12%" class="center">Qty</th>
                <th width="20%" class="right">Harga</th>
                <th width="20%" class="right">Subtotal</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($sale->details as $detail)
                <tr>

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $detail->product->nama_produk ?? '-' }}
                    </td>

                    <td class="center">
                        {{ number_format($detail->qty, 2) }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($detail->harga, 0, ',', '.') }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>

                </tr>
            @endforeach

        </tbody>

    </table>

    <!-- TOTAL -->
    <div class="summary">

        <table>

            <tr class="grand-total">
                <td>Total Penjualan</td>
                <td class="right">
                    Rp {{ number_format($sale->total, 0, ',', '.') }}
                </td>
            </tr>

        </table>

    </div>

    <div style="clear: both;"></div>

    <!-- FOOTER -->
    <div class="footer">

        <p>
            Mojokerto,
            {{ now()->translatedFormat('d F Y') }}
        </p>

        <p>Petugas,</p>

        <br><br><br><br>

        <p>
            <strong>{{ $sale->user->name ?? '-' }}</strong>
        </p>

    </div>


</body>

</html>
