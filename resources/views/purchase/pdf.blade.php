<!DOCTYPE html>
<html>

<head>
    <title>Laporan Pembelian</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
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
            margin: 3px 0;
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

        /* BOX INFO TRANSAKSI */
        .card {
            background: #f9fafb;
            padding: 10px 12px;
            margin-bottom: 10px;
            border-left: 4px solid #3b82f6;
        }

        .card b {
            color: #111;
        }

        /* BADGE STATUS */
        .badge {
            padding: 3px 8px;
            font-size: 10px;
            border-radius: 4px;
            display: inline-block;
        }

        .draft {
            background: #fef3c7;
            color: #92400e;
        }

        .received {
            background: #dcfce7;
            color: #166534;
        }

        .cancel {
            background: #fee2e2;
            color: #991b1b;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background: #f3f4f6;
            padding: 10px;
            font-size: 11px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        /* TOTAL */
        .total-row {
            background: #f9fafb;
            font-weight: bold;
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
            <p>Laporan Pembelian - Sistem Inventory</p>
        </div>

        <div style="clear: both;"></div>

        <div class="title">
            <h3>LAPORAN PEMBELIAN</h3>
        </div>

        <hr>
    </div>

    <!-- LOOP PURCHASE -->
    @foreach ($purchase as $item)
        <!-- INFO BOX -->
        <div class="card">

            <b>Kode:</b> {{ $item->kode_pembelian }} <br>
            <b>Tanggal:</b> {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }} <br>
            <b>Supplier:</b> {{ $item->supplier->nama_supplier ?? '-' }} <br>

            <b>Status:</b>
            <span style="display: inline-block; line-height: 1; padding: 4px 10px; margin-bottom: -5.5px;"
                class="badge
        @if ($item->status == 'received') received
        @elseif($item->status == 'draft') draft
        @else cancel @endif">
                {{ ucfirst($item->status) }}
            </span>

        </div>

        <!-- DETAIL TABLE -->
        <table>

            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="center">Qty</th>
                    <th class="right">Harga</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($item->details as $detail)
                    <tr>
                        <td>{{ $detail->product->nama_produk ?? '-' }}</td>

                        <td class="center">{{ $detail->qty }}</td>

                        <td class="right">
                            {{ number_format($detail->harga, 0, ',', '.') }}
                        </td>

                        <td class="right">
                            {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach

                <!-- TOTAL -->
                <tr class="total-row">
                    <td colspan="3" class="right">Grand Total</td>
                    <td class="right">
                        {{ number_format($item->grand_total, 0, ',', '.') }}
                    </td>
                </tr>

            </tbody>

        </table>
    @endforeach

</body>

</html>
