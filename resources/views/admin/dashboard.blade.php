
@extends('Layouts.admin.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .ds-dashboard {
        color: #171717;
        padding-bottom: 25px;
        perspective: 1200px;
    }

    .ds-dashboard * {
        box-sizing: border-box;
    }

    .ds-kicker {
        display: block;
        color: #999;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 9px;
    }

    /* HERO SECTION */
    .ds-hero {
        position: relative;
        min-height: 300px;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding: 42px 45px;
        border-radius: 20px;
        color: white;
        background:
            radial-gradient(ellipse at 80% 45%, #555 0%, transparent 32%),
            linear-gradient(115deg, #101010, #242424 65%, #373737);
        box-shadow: 0 22px 45px rgba(0,0,0,.15);
        transform-style: preserve-3d;
        transition: .4s ease;
    }

    .ds-hero:hover {
        transform: translateY(-4px) rotateX(1deg);
        box-shadow: 0 30px 55px rgba(0,0,0,.2);
    }

    .ds-hero-copy {
        position: relative;
        z-index: 2;
        max-width: 580px;
        transform: translateZ(25px);
    }

    .ds-hero .ds-kicker {
        color: #aaa;
    }

    .ds-hero h1 {
        font-size: clamp(34px, 4vw, 51px);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -2px;
        margin-bottom: 15px;
    }

    .ds-hero h1 span {
        color: #aaa;
    }

    .ds-hero p {
        max-width: 430px;
        color: #bbb;
        font-size: 13px;
        line-height: 1.8;
    }

    .ds-hero-actions {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    .ds-btn-light {
        padding: 11px 19px;
        border-radius: 9px;
        background: #f5f5f5;
        color: #111;
        border: 1px solid #f5f5f5;
        font-size: 12px;
        font-weight: 700;
        transition: .3s;
    }

    .ds-btn-light:hover {
        background: #c8c8c8;
        color: #111;
        transform: translateY(-3px);
    }

    .ds-text-link {
        color: #ddd;
        text-decoration: none;
        font-size: 12px;
        transition: .3s;
    }

    .ds-text-link:hover {
        color: white;
        transform: translateX(4px);
    }

    /* 3D DECORATION */
    .ds-hero-art {
        position: absolute;
        right: 65px;
        top: 50%;
        width: 250px;
        height: 230px;
        transform: translateY(-50%) translateZ(45px);
        display: grid;
        place-items: center;
    }

    .ds-art-ring {
        position: absolute;
        width: 185px;
        height: 185px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 50%;
        box-shadow:
            0 0 0 18px rgba(255,255,255,.025),
            0 0 0 38px rgba(255,255,255,.018),
            inset 0 0 35px rgba(255,255,255,.08);
        animation: dsRotate 18s linear infinite;
    }

    .ds-art-scissors {
        position: relative;
        z-index: 2;
        font-size: 105px;
        color: #ddd;
        filter: drop-shadow(12px 20px 12px rgba(0,0,0,.65));
        animation: dsFloat 4s ease-in-out infinite;
    }

    .ds-art-word {
        position: absolute;
        right: 0;
        bottom: 0;
        font-size: 10px;
        line-height: 1.6;
        font-weight: 800;
        letter-spacing: 3px;
        color: #888;
        text-align: right;
    }

    .ds-art-index {
        position: absolute;
        top: 0;
        left: 0;
        font-size: 10px;
        letter-spacing: 2px;
        color: #aaa;
    }

    .ds-hero-foot {
        position: absolute;
        bottom: 16px;
        left: 45px;
        right: 45px;
        display: flex;
        justify-content: space-between;
        border-top: 1px solid rgba(255,255,255,.12);
        padding-top: 11px;
        color: #888;
        font-size: 9px;
        letter-spacing: 1.5px;
    }

    @keyframes dsFloat {
        0%, 100% { transform: translateY(0) rotate(-22deg); }
        50% { transform: translateY(-13px) rotate(-16deg); }
    }

    @keyframes dsRotate {
        from { transform: rotate(0); }
        to { transform: rotate(360deg); }
    }

    /* SECTION HEADING */
    .ds-section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 15px;
        margin: 32px 0 18px;
    }

    .ds-section-heading h2 {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.7px;
        margin: 0 0 5px;
    }

    .ds-section-heading p {
        color: #888;
        font-size: 12px;
        margin: 0;
    }

    .ds-date-chip {
        padding: 9px 13px;
        border: 1px solid #e9e9e9;
        background: white;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 600;
        color: #555;
        white-space: nowrap;
    }

    /* STATISTICS */
    .ds-stat-card {
        position: relative;
        overflow: hidden;
        height: 100%;
        min-height: 145px;
        padding: 21px;
        border: 1px solid #ededed;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 16px rgba(0,0,0,.025);
        transform-style: preserve-3d;
        transition: transform .35s, box-shadow .35s;
    }

    .ds-stat-card:hover {
        transform: translateY(-7px) rotateX(3deg) rotateY(-2deg);
        box-shadow: 0 18px 30px rgba(0,0,0,.1);
    }

    .ds-stat-card::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -35px;
        bottom: -45px;
        border-radius: 50%;
        background: rgba(0,0,0,.035);
        transition: .4s;
    }

    .ds-stat-card:hover::after {
        transform: scale(1.7);
    }

    .ds-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #777;
        font-size: 11px;
        font-weight: 600;
    }

    .ds-stat-icon {
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #f1f1f1;
        color: #222;
        font-size: 16px;
    }

    .ds-stat-number {
        margin-top: 16px;
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -1.5px;
        line-height: 1;
    }

    .ds-stat-bottom {
        margin-top: 9px;
        color: #999;
        font-size: 10px;
    }

    .ds-stat-dark {
        background: #171717;
        border-color: #171717;
        color: white;
    }

    .ds-stat-dark .ds-stat-top,
    .ds-stat-dark .ds-stat-bottom {
        color: #aaa;
    }

    .ds-stat-dark .ds-stat-icon {
        background: #ddd;
        color: #111;
    }

    /* PANELS */
    .ds-panel {
        height: 100%;
        padding: 23px;
        border: 1px solid #ededed;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 18px rgba(0,0,0,.025);
        transition: .3s;
    }

    .ds-panel:hover {
        box-shadow: 0 14px 28px rgba(0,0,0,.06);
    }

    .ds-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 22px;
    }

    .ds-panel-heading h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .ds-panel-heading p {
        color: #999;
        font-size: 11px;
        margin: 0;
    }

    .ds-mini-label {
        padding: 7px 10px;
        border-radius: 7px;
        background: #f3f3f3;
        color: #777;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    /* ACTIVITY CHART */
    .ds-chart {
        height: 205px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 12px;
        padding: 15px 8px 0;
        border-bottom: 1px solid #eee;
        background: repeating-linear-gradient(
            to bottom,
            transparent 0,
            transparent 49px,
            #f1f1f1 50px
        );
    }

    .ds-chart-item {
        flex: 1;
        min-width: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: end;
        gap: 9px;
    }

    .ds-chart-bar-wrap {
        width: 100%;
        max-width: 42px;
        height: 155px;
        display: flex;
        align-items: end;
        justify-content: center;
    }

    .ds-chart-bar {
        width: 100%;
        min-height: 5px;
        border-radius: 7px 7px 3px 3px;
        background: linear-gradient(180deg, #aaa, #222);
        box-shadow: 0 5px 12px rgba(0,0,0,.13);
        transform-origin: bottom;
        animation: dsBarIn .8s ease both;
        transition: .3s;
    }

    .ds-chart-item:hover .ds-chart-bar {
        filter: brightness(1.3);
        transform: scaleX(1.12);
    }

    .ds-chart-item strong {
        color: #333;
        font-size: 10px;
    }

    .ds-chart-item small {
        color: #888;
        font-size: 10px;
    }

    @keyframes dsBarIn {
        from { transform: scaleY(.1); }
        to { transform: scaleY(1); }
    }

    /* NEXT SCHEDULE */
    .ds-schedule-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .ds-schedule-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #fafafa;
        border: 1px solid #f0f0f0;
        border-radius: 10px;
        transition: .3s;
    }

    .ds-schedule-item:hover {
        background: #f1f1f1;
        transform: translateX(4px);
    }

    .ds-schedule-time {
        min-width: 52px;
        font-size: 12px;
        font-weight: 800;
    }

    .ds-schedule-info {
        flex: 1;
        min-width: 0;
    }

    .ds-schedule-info strong {
        display: block;
        font-size: 11px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ds-schedule-info small {
        color: #999;
        font-size: 10px;
    }

    .ds-schedule-status {
        padding: 5px 7px;
        border-radius: 5px;
        background: #eaeaea;
        color: #777;
        font-size: 9px;
    }

    /* BOOKING TABLE */
    .ds-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ds-table th {
        padding: 12px 13px;
        background: #f8f8f8;
        color: #888;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
        text-align: left;
        white-space: nowrap;
    }

    .ds-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #f0f0f0;
        color: #555;
        font-size: 11px;
        vertical-align: middle;
    }

    .ds-table tbody tr {
        transition: .25s;
    }

    .ds-table tbody tr:hover {
        background: #fafafa;
    }

    .ds-table tr:last-child td {
        border-bottom: 0;
    }

    .ds-booking-code {
        color: #222;
        font-weight: 800;
    }

    .ds-status {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ds-status-menunggu {
        background: #fff4d8;
        color: #8c6500;
    }

    .ds-status-sedang {
        background: #e4efff;
        color: #285c9c;
    }

    .ds-status-selesai {
        background: #e5f5e9;
        color: #28733d;
    }

    .ds-status-dibatalkan {
        background: #fce8e8;
        color: #a33a3a;
    }

    .ds-outline-link {
        padding: 9px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        color: #222;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        transition: .3s;
    }

    .ds-outline-link:hover {
        background: #171717;
        color: white;
        border-color: #171717;
    }

    /* EMPTY STATE */
    .ds-empty-state {
        min-height: 185px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 20px;
        text-align: center;
        color: #999;
    }

    .ds-empty-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: #f2f2f2;
        color: #555;
        font-size: 20px;
        margin-bottom: 12px;
    }

    .ds-empty-state strong {
        color: #444;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .ds-empty-state small {
        color: #999;
        font-size: 10px;
    }

    .ds-table-empty {
        padding: 35px 15px;
        text-align: center;
        color: #999;
        font-size: 11px;
    }

    .ds-table-empty i {
        display: block;
        font-size: 27px;
        margin-bottom: 9px;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .ds-hero {
            min-height: 310px;
            padding: 30px 25px 65px;
        }

        .ds-hero-art {
            right: -95px;
            opacity: .25;
            transform: translateY(-50%) scale(.8);
        }

        .ds-hero-foot {
            left: 25px;
            right: 25px;
            font-size: 7px;
        }

        .ds-section-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .ds-panel {
            padding: 17px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ds-dashboard *,
        .ds-dashboard *::before,
        .ds-dashboard *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="ds-dashboard">

    {{-- HERO --}}
    <section class="ds-hero mb-4">

        <div class="ds-hero-copy">
            <span class="ds-kicker">DIMENSI HAIR STUDIO · MANAGEMENT</span>

            <h1>
                Welcome back<span>.</span><br>
                Keep it sharp.
            </h1>

            <p>
                Pantau aktivitas studio, kelola antrean, dan pastikan
                setiap pelanggan mendapatkan pengalaman terbaik.
            </p>

            <div class="ds-hero-actions">
                <a href="{{ route('admin.antrean.index') }}" class="btn ds-btn-light">
                    <i class="bi bi-ticket-perforated me-2"></i>
                    Lihat Antrean
                </a>

                <a href="{{ route('admin.bookings.index') }}" class="ds-text-link">
                    Semua booking
                    <i class="bi bi-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="ds-hero-art" aria-hidden="true">
            <div class="ds-art-ring"></div>
            <i class="bi bi-scissors ds-art-scissors"></i>
            <span class="ds-art-word">CUT<br>WITH<br>PRECISION</span>
            <span class="ds-art-index">DS / 01</span>
        </div>

        <div class="ds-hero-foot">
            <span>EST. DEMENSI STUDIO</span>
            <span>BOOKING & QUEUE MANAGEMENT</span>
        </div>

    </section>

    {{-- OVERVIEW --}}
    <section class="ds-section-heading">
        <div>
            <span class="ds-kicker">OVERVIEW</span>
            <h2>Ringkasan aktivitas</h2>
            <p>Gambaran operasional Demensi Studio hari ini.</p>
        </div>

        <span class="ds-date-chip">
            <i class="bi bi-calendar3 me-2"></i>
            <span id="ds-today"></span>
        </span>
    </section>

    {{-- STATISTICS --}}
    <section class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="ds-stat-card">
                <div class="ds-stat-top">
                    <span>Booking hari ini</span>
                    <span class="ds-stat-icon">
                        <i class="bi bi-calendar-check"></i>
                    </span>
                </div>
                <div class="ds-stat-number">{{ $totalBooking }}</div>
                <div class="ds-stat-bottom">Total reservasi hari ini</div>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="ds-stat-card">
                <div class="ds-stat-top">
                    <span>Dalam antrean</span>
                    <span class="ds-stat-icon">
                        <i class="bi bi-ticket-perforated"></i>
                    </span>
                </div>
                <div class="ds-stat-number">{{ $totalAntrean }}</div>
                <div class="ds-stat-bottom">Menunggu dan sedang dilayani</div>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="ds-stat-card">
                <div class="ds-stat-top">
                    <span>Selesai dilayani</span>
                    <span class="ds-stat-icon">
                        <i class="bi bi-check2-circle"></i>
                    </span>
                </div>
                <div class="ds-stat-number">{{ $totalSelesai }}</div>
                <div class="ds-stat-bottom">Booking selesai hari ini</div>
            </article>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <article class="ds-stat-card ds-stat-dark">
                <div class="ds-stat-top">
                    <span>Barber aktif</span>
                    <span class="ds-stat-icon">
                        <i class="bi bi-person-workspace"></i>
                    </span>
                </div>
                <div class="ds-stat-number">{{ $totalBarberAktif }}</div>
                <div class="ds-stat-bottom">Barber dengan status aktif</div>
            </article>
        </div>

    </section>

    {{-- ACTIVITY AND SCHEDULE --}}
    <section class="row g-3 mb-4">

        <div class="col-12 col-xl-8">
            <div class="ds-panel">

                <div class="ds-panel-heading">
                    <div>
                        <span class="ds-kicker">ACTIVITY</span>
                        <h3>Aktivitas booking</h3>
                        <p>Jumlah reservasi selama 7 hari terakhir.</p>
                    </div>

                    <span class="ds-mini-label">LAST 7 DAYS</span>
                </div>

                <div class="ds-chart">
                    @foreach ($aktivitasBooking as $aktivitas)
                        <div class="ds-chart-item">

                            <strong>{{ $aktivitas['jumlah'] }}</strong>

                            <div class="ds-chart-bar-wrap">
                                <div
                                    class="ds-chart-bar"
                                    style="height: {{ max(5, ($aktivitas['jumlah'] / $maksimalAktivitas) * 100) }}%;"
                                    title="{{ $aktivitas['jumlah'] }} booking"
                                ></div>
                            </div>

                            <small>{{ $aktivitas['tanggal'] }}</small>

                        </div>
                    @endforeach
                </div>

            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="ds-panel">

                <div class="ds-panel-heading">
                    <div>
                        <span class="ds-kicker">TODAY</span>
                        <h3>Jadwal berikutnya</h3>
                        <p>Booking yang masih menunggu.</p>
                    </div>

                    <span class="ds-mini-label">
                        <i class="bi bi-clock"></i>
                    </span>
                </div>

                @if ($jadwalBerikutnya->count())

                    <div class="ds-schedule-list">

                        @foreach ($jadwalBerikutnya as $jadwal)
                            <div class="ds-schedule-item">

                                <div class="ds-schedule-time">
                                    {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}
                                </div>

                                <div class="ds-schedule-info">
                                    <strong>{{ $jadwal->nama_customer }}</strong>
                                    <small>
                                        {{ $jadwal->barber->user->name ?? 'Barber belum tersedia' }}
                                    </small>
                                </div>

                                <span class="ds-schedule-status">Menunggu</span>

                            </div>
                        @endforeach

                    </div>

                @else

                    <div class="ds-empty-state">
                        <span class="ds-empty-icon">
                            <i class="bi bi-calendar2-week"></i>
                        </span>
                        <strong>Belum ada jadwal berikutnya</strong>
                        <small>Booking yang menunggu akan muncul di sini.</small>
                    </div>

                @endif

            </div>
        </div>

    </section>

    {{-- LATEST BOOKINGS --}}
    <section class="ds-panel mb-4">

        <div class="ds-panel-heading">
            <div>
                <span class="ds-kicker">LATEST RESERVATIONS</span>
                <h3>Booking terbaru</h3>
                <p>Reservasi yang terakhir masuk ke sistem.</p>
            </div>

            <a href="{{ route('admin.bookings.index') }}" class="ds-outline-link">
                Semua booking
                <i class="bi bi-arrow-up-right ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">

            <table class="ds-table">

                <thead>
                    <tr>
                        <th>KODE BOOKING</th>
                        <th>PELANGGAN</th>
                        <th>BARBER</th>
                        <th>TANGGAL</th>
                        <th>JAM</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($bookingTerbaru as $booking)

                        <tr>
                            <td>
                                <span class="ds-booking-code">
                                    {{ $booking->kode_booking }}
                                </span>
                            </td>

                            <td>{{ $booking->nama_customer }}</td>

                            <td>
                                {{ $booking->barber->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($booking->tanggal)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($booking->jam)->format('H:i') }}
                            </td>

                            <td>
                                @if ($booking->status === 'menunggu')
                                    <span class="ds-status ds-status-menunggu">
                                        Menunggu
                                    </span>
                                @elseif ($booking->status === 'sedang_dilayani')
                                    <span class="ds-status ds-status-sedang">
                                        Sedang dilayani
                                    </span>
                                @elseif ($booking->status === 'selesai')
                                    <span class="ds-status ds-status-selesai">
                                        Selesai
                                    </span>
                                @elseif ($booking->status === 'dibatalkan')
                                    <span class="ds-status ds-status-dibatalkan">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="ds-table-empty">
                                    <i class="bi bi-inbox"></i>
                                    <strong>Belum ada booking yang tercatat</strong>
                                    <div>
                                        Data reservasi akan tampil ketika pelanggan mulai melakukan booking.
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

<script>
    const dsToday = document.getElementById('ds-today');

    if (dsToday) {
        dsToday.textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(new Date());
    }
</script>

@endsection
