
@extends('Layouts.admin.app')

@section('title', 'Notifikasi')

@section('content')

<style>
    .notification-page {
        padding: 25px;
    }

    .notification-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .notification-heading h3 {
        font-size: 24px;
        font-weight: 750;
        color: #171717;
        margin-bottom: 7px;
    }

    .notification-heading p {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    .notification-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .notification-stat {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 12px;
        padding: 22px;
    }

    .notification-stat span {
        display: block;
        color: #888;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .notification-stat h3 {
        color: #171717;
        font-size: 27px;
        font-weight: 750;
        margin: 0;
    }

    .notification-panel {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 12px;
        overflow: hidden;
    }

    .notification-panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .notification-panel-header h5 {
        color: #171717;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .notification-panel-header p {
        color: #999;
        font-size: 12px;
        margin: 0;
    }

    .mark-all-button {
        background: #171717;
        color: #fff;
        border: none;
        border-radius: 7px;
        padding: 9px 14px;
        font-size: 11px;
        font-weight: 600;
    }

    .mark-all-button:hover {
        background: #444;
    }

    .notification-list {
        padding: 0;
    }

    .notification-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #f1f1f1;
        transition: .2s;
    }

    .notification-item:hover {
        background: #fafafa;
    }

    .notification-item.unread {
        background: #fcfcfc;
    }

    .notification-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #f1f1f1;
        color: #333;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-content h6 {
        color: #222;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .notification-content p {
        color: #777;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 7px;
    }

    .notification-content small {
        color: #aaa;
        font-size: 10px;
    }

    .unread-indicator {
        display: inline-block;
        width: 7px;
        height: 7px;
        background: #171717;
        border-radius: 50%;
        margin-left: 5px;
        vertical-align: middle;
    }

    .notification-actions {
        flex-shrink: 0;
    }

    .mark-read-button {
        background: #fff;
        border: 1px solid #e5e5e5;
        color: #555;
        border-radius: 6px;
        padding: 7px 10px;
        font-size: 10px;
        font-weight: 600;
    }

    .mark-read-button:hover {
        background: #171717;
        color: #fff;
        border-color: #171717;
    }

    .read-label {
        color: #aaa;
        font-size: 10px;
    }

    .notification-empty {
        text-align: center;
        padding: 60px 20px;
    }

    .notification-empty i {
        display: block;
        font-size: 35px;
        color: #ccc;
        margin-bottom: 12px;
    }

    .notification-empty strong {
        display: block;
        color: #444;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .notification-empty p {
        color: #999;
        font-size: 12px;
        margin: 0;
    }

    .notification-pagination {
        padding: 18px 22px;
    }

    .notification-alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .notification-alert.success {
        background: #eaf5ed;
        color: #34734a;
    }

    @media (max-width: 768px) {
        .notification-page {
            padding: 15px;
        }

        .notification-summary {
            grid-template-columns: 1fr;
        }

        .notification-item {
            flex-wrap: wrap;
        }

        .notification-actions {
            margin-left: 57px;
        }
    }
</style>

<div class="notification-page">

    {{-- Header --}}
    <div class="notification-heading">
        <div>
            <h3>Notifikasi</h3>
            <p>Pantau informasi dan aktivitas terbaru Demensi Studio.</p>
        </div>
    </div>

    {{-- Pesan Berhasil --}}
    @if(session('success'))
        <div class="notification-alert success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="notification-summary">

        <div class="notification-stat">
            <span>Total Notifikasi</span>
            <h3>{{ number_format($totalNotifikasi) }}</h3>
        </div>

        <div class="notification-stat">
            <span>Belum Dibaca</span>
            <h3>{{ number_format($belumDibaca) }}</h3>
        </div>

    </div>

    {{-- Daftar Notifikasi --}}
    <div class="notification-panel">

        <div class="notification-panel-header">
            <div>
                <h5>Semua Notifikasi</h5>
                <p>Informasi aktivitas booking dan operasional studio.</p>
            </div>

            @if($belumDibaca > 0)
                <form action="{{ route('admin.notifications.read-all') }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="mark-all-button">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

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
                @endphp

                <div class="notification-item {{ $notification->read_at ? '' : 'unread' }}">

                    <div class="notification-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <div class="notification-content">

                        <h6>
                            {{ $judul }}

                            @if(!$notification->read_at)
                                <span class="unread-indicator"></span>
                            @endif
                        </h6>

                        <p>{{ $pesan }}</p>

                        <small>
                            {{ $notification->created_at->translatedFormat('d M Y, H:i') }}
                        </small>

                    </div>

                    <div class="notification-actions">

                        @if(!$notification->read_at)

                            <form action="{{ route('admin.notifications.read', $notification->id) }}"
                                  method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="mark-read-button">
                                    Tandai Dibaca
                                </button>
                            </form>

                        @else

                            <span class="read-label">
                                Sudah dibaca
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                <div class="notification-empty">
                    <i class="bi bi-bell-slash"></i>
                    <strong>Belum Ada Notifikasi</strong>
                    <p>Notifikasi aktivitas studio akan muncul di halaman ini.</p>
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())
            <div class="notification-pagination">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
