
@extends('Layouts.admin.app')

@section('title', 'Laporan')

@section('content')

<style>
    .report-page {
        color: #202020;
    }

    .report-page .report-heading {
        font-size: 25px;
        font-weight: 700;
        letter-spacing: -0.7px;
    }

    .report-page .report-subtitle {
        color: #888;
        font-size: 13px;
    }

    .report-page .report-card {
        background: #fff;
        border: 1px solid #eeeeee;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,.025);
    }

    .report-page .section-heading {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: -.3px;
    }

    .report-page .section-description {
        font-size: 12px;
        color: #999;
    }

    .report-page .stat-card {
        position: relative;
        overflow: hidden;
        padding: 20px;
        min-height: 145px;
        transition: .2s ease;
    }

    .report-page .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,.07);
    }

    .report-page .stat-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #f3f3f3;
        color: #333;
        font-size: 18px;
    }

    .report-page .stat-label {
        color: #888;
        font-size: 12px;
        font-weight: 500;
    }

    .report-page .stat-number {
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -1px;
        margin-top: 13px;
        line-height: 1.2;
    }

    .report-page .stat-note {
        color: #999;
        font-size: 11px;
        margin-top: 5px;
    }

    .report-page .filter-label {
        font-size: 12px;
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
    }

    .report-page .form-control,
    .report-page .form-select {
        min-height: 43px;
        border-radius: 9px;
        border-color: #e8e8e8;
        font-size: 13px;
        box-shadow: none;
    }

    .report-page .form-control:focus,
    .report-page .form-select:focus {
        border-color: #888;
        box-shadow: 0 0 0 3px rgba(0,0,0,.05);
    }

    .report-page .btn-dark {
        background: #171717;
        border-color: #171717;
        border-radius: 9px;
        min-height: 43px;
        font-size: 12px;
        font-weight: 600;
    }

    .report-page .btn-dark:hover {
        background: #333;
        border-color: #333;
    }

    .report-page .btn-export {
        background: #171717;
        color: #fff;
        border-radius: 9px;
        padding: 11px 17px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s ease;
    }

    .report-page .btn-export:hover {
        background: #383838;
        color: #fff;
        transform: translateY(-1px);
    }

    .report-page .period-info {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        background: #f6f6f6;
        color: #666;
        border-radius: 8px;
        font-size: 11px;
    }

    .report-page .trend-row {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 21px;
    }

    .report-page .trend-label {
        width: 90px;
        flex-shrink: 0;
        font-size: 12px;
        font-weight: 600;
        color: #555;
    }

    .report-page .trend-track {
        height: 11px;
        background: #f0f0f0;
        border-radius: 20px;
        flex: 1;
        overflow: hidden;
    }

    .report-page .trend-fill {
        height: 100%;
        background: linear-gradient(90deg, #333, #888);
        border-radius: 20px;
        min-width: 3px;
    }

    .report-page .trend-value {
        width: 90px;
        text-align: right;
        font-size: 12px;
        font-weight: 650;
        color: #444;
    }

    .report-page .table thead th {
        background: #f8f8f8;
        color: #777;
        font-size: 11px;
        font-weight: 650;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px 17px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .report-page .table tbody td {
        padding: 16px 17px;
        font-size: 12px;
        border-bottom: 1px solid #f0f0f0;
    }

    .report-page .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .report-page .barber-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #ededed;
        color: #333;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        margin-right: 9px;
    }

    .report-page .status-number {
        display: inline-block;
        min-width: 34px;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f4f4f4;
        text-align: center;
        font-weight: 650;
    }

    .report-page .empty-state {
        padding: 45px 15px;
        text-align: center;
    }

    .report-page .empty-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 15px;
        border-radius: 15px;
        background: #f4f4f4;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        color: #777;
    }

    @media (max-width: 768px) {
        .report-page .report-heading {
            font-size: 21px;
        }

        .report-page .stat-number {
            font-size: 24px;
        }

        .report-page .trend-label {
            width: 75px;
            font-size: 11px;
        }

        .report-page .trend-value {
            width: 75px;
            font-size: 11px;
        }
    }
</style>

<div class="container-fluid py-4 report-page">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="text-muted small">INSIGHTS</span>
                <i class="bi bi-chevron-right text-muted" style="font-size: 9px;"></i>
                <span class="small fw-semibold">Laporan</span>
            </div>

            <h4 class="report-heading mb-1">Laporan Studio</h4>

            <p class="report-subtitle mb-0">
                Pantau aktivitas booking dan performa operasional Demensi Studio.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.export-pdf', request()->only(['periode', 'tanggal_mulai', 'tanggal_selesai'])) }}"
                class="btn-export">
                <i class="bi bi-file-earmark-pdf"></i>
                Export PDF
            </a>
        </div>

    </div>


    {{-- FILTER PERIODE --}}
    <div class="report-card p-4 mb-4">

        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-funnel text-secondary"></i>
            <span class="fw-bold small">Filter Laporan</span>
        </div>

        <form action="{{ route('admin.reports.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-lg-3 col-md-6">
                    <label class="filter-label">Periode Laporan</label>

                    <select name="periode" id="periode" class="form-select">
                        <option value="hari_ini" {{ $periode == 'hari_ini' ? 'selected' : '' }}>
                            Hari Ini
                        </option>

                        <option value="minggu_ini" {{ $periode == 'minggu_ini' ? 'selected' : '' }}>
                            Minggu Ini
                        </option>

                        <option value="bulan_ini" {{ $periode == 'bulan_ini' ? 'selected' : '' }}>
                            Bulan Ini
                        </option>

                        <option value="custom" {{ $periode == 'custom' ? 'selected' : '' }}>
                            Rentang Tanggal
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6 custom-date">
                    <label class="filter-label">Tanggal Mulai</label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        class="form-control"
                        value="{{ request('tanggal_mulai') }}"
                    >
                </div>

                <div class="col-lg-3 col-md-6 custom-date">
                    <label class="filter-label">Tanggal Selesai</label>

                    <input
                        type="date"
                        name="tanggal_selesai"
                        class="form-control"
                        value="{{ request('tanggal_selesai') }}"
                    >
                </div>

                <div class="col-lg-3 col-md-6">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-search me-2"></i>
                        Tampilkan Laporan
                    </button>
                </div>

            </div>

        </form>

        <div class="mt-3">
            <span class="period-info">
                <i class="bi bi-calendar3"></i>

                {{ $tanggalMulai->translatedFormat('d F Y') }}
                -
                {{ $tanggalSelesai->translatedFormat('d F Y') }}
            </span>
        </div>

    </div>


    {{-- RINGKASAN STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- Total Booking --}}
        <div class="col-xl col-md-4 col-sm-6">
            <div class="report-card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Total Booking</span>
                    <div class="stat-icon">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $totalBooking }}</div>
                <div class="stat-note">Seluruh aktivitas booking</div>
            </div>
        </div>

        {{-- Menunggu --}}
        <div class="col-xl col-md-4 col-sm-6">
            <div class="report-card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Menunggu</span>
                    <div class="stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $totalMenunggu }}</div>
                <div class="stat-note">Belum dilayani</div>
            </div>
        </div>

        {{-- Dilayani --}}
        <div class="col-xl col-md-4 col-sm-6">
            <div class="report-card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Sedang Dilayani</span>
                    <div class="stat-icon">
                        <i class="bi bi-scissors"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $totalDilayani }}</div>
                <div class="stat-note">Dalam proses pelayanan</div>
            </div>
        </div>

        {{-- Selesai --}}
        <div class="col-xl col-md-4 col-sm-6">
            <div class="report-card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Selesai</span>
                    <div class="stat-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $totalSelesai }}</div>
                <div class="stat-note">Pelayanan terselesaikan</div>
            </div>
        </div>

        {{-- Dibatalkan --}}
        <div class="col-xl col-md-4 col-sm-6">
            <div class="report-card stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label">Dibatalkan</span>
                    <div class="stat-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>

                <div class="stat-number">{{ $totalDibatalkan }}</div>
                <div class="stat-note">Booking dibatalkan</div>
            </div>
        </div>

    </div>


    {{-- TREN BOOKING --}}
    <div class="report-card mb-4">

        <div class="p-4 border-bottom">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <div class="section-heading">
                        <i class="bi bi-graph-up me-2 text-secondary"></i>
                        Tren Booking
                    </div>

                    <div class="section-description mt-1">
                        Perkembangan aktivitas booking berdasarkan periode.
                    </div>
                </div>

                <div class="text-end">
                    <div class="fw-bold fs-4">{{ $totalBooking }}</div>
                    <div class="text-muted" style="font-size: 11px;">
                        Total booking
                    </div>
                </div>

            </div>

        </div>

        <div class="p-4">

            @php
                $dataTrenTampil = collect($trenBooking)
                    ->filter(function ($item) {
                        return $item['total'] > 0;
                    });

                $nilaiMaksimal = max($dataTrenTampil->max('total') ?? 0, 1);
            @endphp

            @if($dataTrenTampil->isNotEmpty())

                <div class="mb-3 text-muted" style="font-size: 11px;">
                    <i class="bi bi-info-circle me-1"></i>
                    Hanya periode dengan aktivitas booking yang ditampilkan.
                </div>

                @foreach($dataTrenTampil as $item)

                    <div class="trend-row">

                        <div class="trend-label">
                            {{ $item['tanggal'] }}
                        </div>

                        <div class="trend-track">
                            <div
                                class="trend-fill"
                                style="width: {{ ($item['total'] / $nilaiMaksimal) * 100 }}%;">
                            </div>
                        </div>

                        <div class="trend-value">
                            {{ $item['total'] }} booking
                        </div>

                    </div>

                @endforeach

            @else

                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>

                    <h6 class="fw-bold mb-2">Belum Ada Aktivitas Booking</h6>

                    <p class="text-muted small mb-0">
                        Data tren akan muncul ketika pelanggan mulai melakukan booking.
                    </p>
                </div>

            @endif

        </div>

    </div>


    {{-- PERFORMA BARBER --}}
    <div class="report-card">

        <div class="p-4 border-bottom">

            <div class="section-heading">
                <i class="bi bi-person-workspace me-2 text-secondary"></i>
                Performa Barber
            </div>

            <div class="section-description mt-1">
                Ringkasan aktivitas dan hasil pelayanan setiap barber.
            </div>

        </div>

        <div class="table-responsive">

            <table class="table mb-0 align-middle">

                <thead>
                    <tr>
                        <th class="ps-4" width="70">No.</th>
                        <th>Nama Barber</th>
                        <th class="text-center">Total Booking</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-center">Dibatalkan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($performaBarber as $index => $barber)

                        <tr>

                            <td class="ps-4 text-muted">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center">

                                    <div class="barber-avatar">
                                        {{ strtoupper(substr($barber['nama'], 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="fw-semibold">
                                            {{ $barber['nama'] }}
                                        </div>

                                        <div class="text-muted" style="font-size: 10px;">
                                            Barber Demensi Studio
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td class="text-center">
                                <span class="status-number">
                                    {{ $barber['total_booking'] }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="status-number">
                                    {{ $barber['total_selesai'] }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="status-number">
                                    {{ $barber['total_dibatalkan'] }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                Belum ada data barber.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="px-4 py-3 border-top">
            <div class="text-muted" style="font-size: 11px;">
                <i class="bi bi-shield-check me-1"></i>
                Data laporan diambil langsung dari aktivitas booking Demensi Studio.
            </div>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const periode = document.getElementById('periode');
        const customDateFields = document.querySelectorAll('.custom-date');

        function aturTanggalCustom() {

            const tampilkan = periode.value === 'custom';

            customDateFields.forEach(function (field) {
                field.style.display = tampilkan ? 'block' : 'none';
            });

        }

        periode.addEventListener('change', aturTanggalCustom);

        aturTanggalCustom();

    });
</script>

@endsection
