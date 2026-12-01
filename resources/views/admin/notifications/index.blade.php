
@extends('Layouts.admin.app')

@section('title', 'Notifikasi')

@section('content')

<style>
    /* =====================================================
       NOTIFICATION PAGE - DEMENSI STUDIO
    ===================================================== */

    .notification-page {
        width: 100%;
        padding: 24px;
        color: #171717;
    }

    /* Header */
    .notification-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }

    .notification-heading h3 {
        margin: 0 0 6px;
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -0.7px;
        color: #171717;
    }

    .notification-heading p {
        margin: 0;
        color: #858585;
        font-size: 13px;
        line-height: 1.6;
    }

    .notification-heading-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: #8a8a8a;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .notification-heading-label::before {
        content: "";
        width: 18px;
        height: 1px;
        background: #171717;
    }

    /* Alert */
    .notification-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .notification-alert.success {
        color: #286b45;
        background: #edf7f0;
        border: 1px solid #d9eddf;
    }

    /* Summary */
    .notification-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .notification-stat {
        position: relative;
        display: flex;
        align-items: center;
        gap: 16px;
        min-height: 112px;
        padding: 22px;
        background: #ffffff;
        border: 1px solid #e9e9e9;
        border-radius: 12px;
        transition: border-color .2s ease,
                    transform .2s ease,
                    box-shadow .2s ease;
    }

    .notification-stat:hover {
        border-color: #d7d7d7;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, .035);
    }

    .notification-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        color: #242424;
        background: #f4f4f4;
        border: 1px solid #ededed;
        border-radius: 11px;
        font-size: 19px;
    }

    .notification-stat-content {
        min-width: 0;
    }

    .notification-stat span {
        display: block;
        margin-bottom: 7px;
        color: #858585;
        font-size: 12px;
        font-weight: 500;
    }

    .notification-stat h3 {
        margin: 0;
        color: #171717;
        font-size: 29px;
        font-weight: 750;
        line-height: 1;
        letter-spacing: -1px;
    }

    .notification-stat-description {
        display: block;
        margin-top: 7px;
        color: #aaaaaa;
        font-size: 10px;
    }

    /* Main panel */
    .notification-panel {
        background: #ffffff;
        border: 1px solid #e9e9e9;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(0, 0, 0, .015);
    }

    .notification-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 21px 24px;
        border-bottom: 1px solid #eeeeee;
    }

    .notification-panel-header h5 {
        margin: 0 0 6px;
        color: #171717;
        font-size: 15px;
        font-weight: 750;
    }

    .notification-panel-header p {
        margin: 0;
        color: #929292;
        font-size: 12px;
        line-height: 1.5;
    }

    .notification-panel-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        color: #777777;
        font-size: 11px;
    }

    .notification-panel-count strong {
        color: #171717;
        font-weight: 700;
    }

    /* Buttons */
    .mark-all-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 10px 15px;
        color: #ffffff;
        background: #171717;
        border: 1px solid #171717;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: background .2s ease,
                    transform .2s ease;
    }

    .mark-all-button:hover {
        color: #ffffff;
        background: #353535;
        border-color: #353535;
        transform: translateY(-1px);
    }

    .mark-all-button:active {
        transform: translateY(0);
    }

    /* Notification list */
    .notification-list {
        padding: 0;
    }

    .notification-item {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 22px 24px;
        border-bottom: 1px solid #f0f0f0;
        transition: background .2s ease;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item:hover {
        background: #fafafa;
    }

    .notification-item.unread {
        background: #fcfcfc;
    }

    .notification-item.unread:hover {
        background: #f8f8f8;
    }

    /* Icon */
    .notification-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        color: #353535;
        background: #f2f2f2;
        border: 1px solid #eaeaea;
        border-radius: 11px;
        font-size: 18px;
    }

    .notification-item.unread .notification-icon {
        color: #171717;
        background: #eeeeee;
        border-color: #e1e1e1;
    }

    /* Content */
    .notification-content {
        flex: 1;
        min-width: 0;
        padding-top: 2px;
    }

    .notification-content h6 {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin: 0 0 7px;
        color: #252525;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
    }

    .notification-content p {
        margin: 0 0 9px;
        color: #777777;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .notification-content small {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #aaaaaa;
        font-size: 10px;
        line-height: 1.5;
    }

    .notification-content small i {
        font-size: 11px;
    }

    /* Unread indicator */
    .unread-indicator {
        display: inline-block;
        width: 7px;
        height: 7px;
        flex-shrink: 0;
        background: #171717;
        border-radius: 50%;
    }

    .unread-label {
        display: inline-flex;
        align-items: center;
        padding: 3px 7px;
        color: #8a6b16;
        background: #fff7df;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 600;
    }

    /* Actions */
    .notification-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-shrink: 0;
        min-width: 105px;
        padding-top: 2px;
    }

    .mark-read-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 8px 12px;
        color: #555555;
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: all .2s ease;
    }

    .mark-read-button:hover {
        color: #ffffff;
        background: #171717;
        border-color: #171717;
    }

    .read-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #999999;
        font-size: 10px;
        white-space: nowrap;
    }

    .read-label i {
        color: #777777;
        font-size: 12px;
    }

    /* Empty state */
    .notification-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 270px;
        padding: 45px 20px;
        text-align: center;
    }

    .notification-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin-bottom: 18px;
        color: #888888;
        background: #f5f5f5;
        border: 1px solid #ededed;
        border-radius: 18px;
        font-size: 26px;
    }

    .notification-empty strong {
        display: block;
        margin-bottom: 8px;
        color: #333333;
        font-size: 14px;
        font-weight: 700;
    }

    .notification-empty p {
        max-width: 330px;
        margin: 0;
        color: #999999;
        font-size: 12px;
        line-height: 1.7;
    }

    /* Pagination */
    .notification-pagination {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding: 18px 24px;
        background: #ffffff;
        border-top: 1px solid #eeeeee;
        overflow: hidden;
    }

    .notification-pagination nav {
        display: flex;
        justify-content: flex-end;
        width: 100%;
    }

    .notification-pagination .pagination {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        margin: 0;
        padding: 0;
    }

    .notification-pagination .page-item {
        margin: 0;
    }

    .notification-pagination .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        min-height: 36px;
        padding: 8px 12px;
        color: #555555;
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 7px !important;
        font-size: 11px;
        text-decoration: none;
        box-shadow: none !important;
        transition: all .2s ease;
    }

    .notification-pagination .page-link:hover {
        color: #ffffff;
        background: #171717;
        border-color: #171717;
    }

    .notification-pagination .page-item.active .page-link {
        color: #ffffff;
        background: #171717;
        border-color: #171717;
    }

    .notification-pagination .page-item.disabled .page-link {
        color: #aaaaaa;
        background: #f8f8f8;
        border-color: #eeeeee;
        pointer-events: none;
    }

    /* FIX: Mencegah SVG pagination Laravel membesar */
    .notification-pagination svg {
        display: inline-block !important;
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
        vertical-align: middle;
    }

    .notification-pagination .page-link svg {
        width: 14px !important;
        height: 14px !important;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .notification-page {
            padding: 20px;
        }

        .notification-item {
            padding: 20px;
        }
    }

    @media (max-width: 768px) {
        .notification-page {
            padding: 15px;
        }

        .notification-heading h3 {
            font-size: 22px;
        }

        .notification-summary {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .notification-stat {
            min-height: 95px;
            padding: 18px;
        }

        .notification-panel-header {
            align-items: flex-start;
            padding: 18px;
        }

        .notification-item {
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .notification-content {
            width: calc(100% - 52px);
        }

        .notification-actions {
            width: 100%;
            min-width: 0;
            margin-left: 52px;
            justify-content: flex-start;
        }

        .notification-pagination {
            justify-content: center;
            padding: 15px;
        }

        .notification-pagination nav {
            justify-content: center;
        }

        .notification-pagination .pagination {
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .notification-heading {
            margin-bottom: 18px;
        }

        .notification-panel-header {
            flex-direction: column;
        }

        .mark-all-button {
            width: 100%;
        }

        .notification-content p {
            font-size: 11px;
        }

        .notification-pagination .page-link {
            min-width: 32px;
            min-height: 32px;
            padding: 6px 9px;
        }
    }
</style>

<div class="notification-page">

    {{-- Header --}}
    <div class="notification-heading">
        <div>
            <div class="notification-heading-label">
                Demensi Studio / Insights
            </div>

            <h3>Notifikasi</h3>

            <p>
                Pantau informasi dan aktivitas terbaru Demensi Studio.
            </p>
        </div>
    </div>

    {{-- Pesan Berhasil --}}
    @if(session('success'))
        <div class="notification-alert success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="notification-summary">

        <div class="notification-stat">
            <div class="notification-stat-icon">
                <i class="bi bi-bell"></i>
            </div>

            <div class="notification-stat-content">
                <span>Total Notifikasi</span>

                <h3>
                    {{ number_format($totalNotifikasi) }}
                </h3>

                <small class="notification-stat-description">
                    Seluruh aktivitas studio
                </small>
            </div>
        </div>

        <div class="notification-stat">
            <div class="notification-stat-icon">
                <i class="bi bi-envelope"></i>
            </div>

            <div class="notification-stat-content">
                <span>Belum Dibaca</span>

                <h3>
                    {{ number_format($belumDibaca) }}
                </h3>

                <small class="notification-stat-description">
                    Notifikasi yang perlu diperiksa
                </small>
            </div>
        </div>

    </div>

    {{-- Daftar Notifikasi --}}
    <div class="notification-panel">

        {{-- Panel Header --}}
        <div class="notification-panel-header">

            <div>
                <h5>Semua Notifikasi</h5>

                <p>
                    Informasi aktivitas booking dan operasional studio.
                </p>

                <div class="notification-panel-count">
                    <i class="bi bi-list-ul"></i>

                    <strong>{{ $totalNotifikasi }}</strong>
                    notifikasi tersedia
                </div>
            </div>

            @if($belumDibaca > 0)
                <form
                    action="{{ route('admin.notifications.read-all') }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="mark-all-button">
                        <i class="bi bi-check2-all"></i>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif

        </div>

        {{-- Notification List --}}
        <div class="notification-list">

            @forelse($notifications as $notification)

                @php
                    $data = $notification->data;

                    $judul = $data['title'] ?? 'Notifikasi Demensi Studio';
                    $pesan = $data['message'] ?? 'Terdapat aktivitas baru di studio.';
                    $jenis = $data['type'] ?? 'default';

                    $icon = match($jenis) {
                        'booking_baru' => 'bi-calendar-plus',
                        'booking_dibatalkan' => 'bi-calendar-x',
                        'status_booking' => 'bi-arrow-repeat',
                        default => 'bi-bell',
                    };

                    $belumDibacaItem = !$notification->read_at;
                @endphp

                <div class="notification-item {{ $belumDibacaItem ? 'unread' : '' }}">

                    {{-- Icon --}}
                    <div class="notification-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    {{-- Content --}}
                    <div class="notification-content">

                        <h6>
                            {{ $judul }}

                            @if($belumDibacaItem)
                                <span class="unread-indicator"></span>

                                <span class="unread-label">
                                    Baru
                                </span>
                            @endif
                        </h6>

                        <p>
                            {{ $pesan }}
                        </p>

                        <small>
                            <i class="bi bi-clock"></i>

                            {{ $notification->created_at->translatedFormat('d M Y, H:i') }}
                        </small>

                    </div>

                    {{-- Action --}}
                    <div class="notification-actions">

                        @if($belumDibacaItem)

                            <form
                                action="{{ route('admin.notifications.read', $notification->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="mark-read-button">
                                    <i class="bi bi-check2"></i>
                                    Tandai Dibaca
                                </button>
                            </form>

                        @else

                            <span class="read-label">
                                <i class="bi bi-check2-circle"></i>
                                Sudah dibaca
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                {{-- Empty State --}}
                <div class="notification-empty">

                    <div class="notification-empty-icon">
                        <i class="bi bi-bell-slash"></i>
                    </div>

                    <strong>Belum Ada Notifikasi</strong>

                    <p>
                        Notifikasi aktivitas booking dan operasional
                        Demensi Studio akan muncul di sini.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())

            <div class="notification-pagination">
                {{ $notifications->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

</div>

@endsection
