<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Produk ALDI UMKM</title>
    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #2B1206;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            border-bottom: 3px solid #2B1206;
            padding-bottom: 12px;
        }

        .header-table td {
            vertical-align: middle;
            padding-bottom: 12px;
        }

        .brand-title {
            font-size: 22px;
            font-weight: bold;
            color: #2B1206;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .brand-dot {
            color: #F26722;
        }

        .brand-sub {
            font-size: 10px;
            color: #6B5B53;
            margin-top: 3px;
        }

        .report-title {
            font-size: 15px;
            font-weight: bold;
            color: #2B1206;
            text-transform: uppercase;
            margin: 0;
        }

        .report-meta {
            font-size: 10px;
            color: #6B5B53;
            margin-top: 4px;
        }

        .summary-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            background-color: #FBF7F4;
            border: 1px solid #E6DDD6;
        }

        .summary-box td {
            padding: 8px 12px;
            font-size: 10.5px;
        }

        .summary-label {
            color: #6B5B53;
            font-size: 9.5px;
            text-transform: uppercase;
        }

        .summary-value {
            font-weight: bold;
            font-size: 12px;
            color: #2B1206;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background-color: #2B1206;
            color: #FFFFFF;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.4px;
            padding: 10px 8px;
            text-align: left;
            border: 1px solid #2B1206;
        }

        .data-table td {
            padding: 8px;
            border: 1px solid #E6DDD6;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #FBF7F4;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .product-img {
            width: 65px;
            height: 48px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #DDD;
        }

        .no-img {
            display: inline-block;
            padding: 4px 8px;
            background-color: #EFEAE6;
            color: #7A6A62;
            font-size: 9px;
            border-radius: 3px;
        }

        .badge-kategori {
            display: inline-block;
            padding: 3px 9px;
            background-color: #FCE83A;
            color: #2B1206;
            font-weight: bold;
            font-size: 9.5px;
            border-radius: 10px;
            border: 1px solid #2B1206;
        }

        .harga-text {
            font-weight: bold;
            color: #F26722;
            white-space: nowrap;
        }

        .produk-nama {
            font-weight: bold;
            color: #2B1206;
            font-size: 11px;
        }

        .footer {
            margin-top: 22px;
            border-top: 1px solid #E6DDD6;
            padding-top: 8px;
            font-size: 9.5px;
            color: #7A6A62;
            width: 100%;
            border-collapse: collapse;
        }
    </style>
</head>

<body>
    <table class="header-table">
        <tr>
            <td style="width: 60%;">
                <div class="brand-title">ALDI UMKM<span class="brand-dot">.</span></div>
                <div class="brand-sub">Camilan, Kue, Makanan &amp; Minuman</div>
            </td>
            <td style="width: 40%; text-align: right;">
                <div class="report-title">Laporan Data Produk</div>
                <div class="report-meta">Dicetak pada: {{ date('d M Y, H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <table class="summary-box">
        <tr>
            <td style="width: 33%;">
                <div class="summary-label">Total Produk</div>
                <div class="summary-value">{{ $produks->count() }} Item</div>
            </td>
            <td style="width: 33%;">
                <div class="summary-label">Jumlah Kategori</div>
                <div class="summary-value">{{ $produks->pluck('kategori')->unique()->count() }} Kategori</div>
            </td>
        </tr>
    </table>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th class="text-center" style="width: 80px;">Foto</th>
                <th style="width: 180px;">Nama Produk</th>
                <th class="text-center" style="width: 90px;">Kategori</th>
                <th class="text-right" style="width: 100px;">Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $index => $produk)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        @if ($produk->gambar && file_exists(public_path('images/' . $produk->gambar)))
                            <img src="{{ public_path('images/' . $produk->gambar) }}" alt="Foto"
                                class="product-img">
                        @else
                            <span class="no-img">No Image</span>
                        @endif
                    </td>
                    <td>
                        <div class="produk-nama">{{ $produk->nama_produk }}</div>
                    </td>
                    <td class="text-center">
                        <span class="badge-kategori">{{ $produk->kategori }}</span>
                    </td>
                    <td class="text-right">
                        <span class="harga-text">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                    </td>
                    <td>{{ $produk->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px; color: #7A6A62;">
                        Belum ada data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td>&copy; {{ date('Y') }} ALDI UMKM.</td>
            <td style="text-align: right;">Total: {{ $produks->count() }} Produk</td>
        </tr>
    </table>
</body>

</html>
