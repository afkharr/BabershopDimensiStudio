
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Demensi Studio</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 10px;
            line-height: 1.5;
        }

        .header {
            border-bottom: 3px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 3px;
        }

        .brand-subtitle {
            color: #777;
            font-size: 9px;
            letter-spacing: 3px;
        }

        .report-title {
            text-align: center;
            margin: 25px 0;
        }

        .report-title h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .report-title p {
            color: #666;
            margin: 0;
        }

        .period {
            background: #f3f3f3;
            padding: 10px 12px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            margin: 22px 0 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid #ccc;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            width: 20%;
            border: 1px solid #ddd;
            padding: 10px 5px;
            text-align: center;
        }

        .summary-label {
            color: #666;
            font-size: 9px;
        }

        .summary-value {
            font-size: 18px;
            font-weight: bold;
            margin-top: 4px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .data-table th {
            background: #222;
            color: #fff;
            padding: 9px 8px;
            text-align: left;
            font-size: 9px;
        }

        .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .text-center {
            text-align: center !important;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 15px !important;
        }

        .footer {
            margin-top: 35px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            color: #777;
            font-size: 8px;
            text-align: center;
        }

        .signature {
            width: 220px;
            margin-left: auto;
            margin-top: 35px;
            text-align: center;
        }

        .signature-space {
            height: 55px;
        }
    </style>
</head>

<body>

    {{-- Identitas Studio --}}
    <div class="header">
        <div class="brand">DIMENSI</div>
        <div class="brand-subtitle">HAIR STUDIO · EVO</div>
    </div>

    {{-- Judul Laporan --}}
    <div class="report-title">
        <h2>LAPORAN AKTIVITAS BOOKING</h2>
        <p>Demensi Studio</p>
    </div>

    {{-- Periode Laporan --}}
    <div class="period">
        <strong>Periode Laporan:</strong>
        {{ $tanggalMulai->translatedFormat('d F Y') }}
        -
        {{ $tanggalSelesai->translatedFormat('d F Y') }}
        <br>

        <strong>Tanggal Dicetak:</strong>
        {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    {{-- Ringkasan Booking --}}
    <div class="section-title">
        A. Ringkasan Booking
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Booking</div>
                <div class="summary-value">{{ $totalBooking }}</div>
            </td>

            <td>
                <div class="summary-label">Menunggu</div>
                <div class="summary-value">{{ $totalMenunggu }}</div>
            </td>

            <td>
                <div class="summary-label">Dilayani</div>
                <div class="summary-value">{{ $totalDilayani }}</div>
            </td>

            <td>
                <div class="summary-label">Selesai</div>
                <div class="summary-value">{{ $totalSelesai }}</div>
            </td>

            <td>
                <div class="summary-label">Dibatalkan</div>
                <div class="summary-value">{{ $totalDibatalkan }}</div>
            </td>
        </tr>
    </table>

    {{-- Tren Booking --}}
    <div class="section-title">
        B. Tren Booking
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="15%">No.</th>
                <th>Periode</th>
                <th width="30%" class="text-center">Jumlah Booking</th>
            </tr>
        </thead>

        <tbody>
            @php
                $dataTrenTampil = collect($trenBooking)
                    ->filter(function ($item) {
                        return $item['total'] > 0;
                    });
            @endphp

            @forelse($dataTrenTampil as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td class="text-center">{{ $item['total'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty">
                        Belum ada aktivitas booking pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Performa Barber --}}
    <div class="section-title">
        C. Performa Barber
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="10%">No.</th>
                <th>Nama Barber</th>
                <th class="text-center">Total Booking</th>
                <th class="text-center">Selesai</th>
                <th class="text-center">Dibatalkan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($performaBarber as $index => $barber)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $barber['nama'] }}</td>
                    <td class="text-center">{{ $barber['total_booking'] }}</td>
                    <td class="text-center">{{ $barber['total_selesai'] }}</td>
                    <td class="text-center">{{ $barber['total_dibatalkan'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data performa barber.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tanda Tangan --}}
    <div class="signature">
        <div>Mengetahui,</div>
        <strong>Owner Demensi Studio</strong>
        <div class="signature-space"></div>
        <div>________________________</div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Informasi Booking Demensi Studio.
    </div>

</body>
</html>
