
@extends('Layouts.admin.app')

@section('title', 'Detail Pelanggan')

@section('content')

<style>
    .customer-detail-page {
        padding: 25px;
    }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .detail-heading h3 {
        color: #171717;
        font-size: 24px;
        font-weight: 750;
        margin-bottom: 7px;
    }

    .detail-heading p {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        color: #444;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .back-button:hover {
        background: #f5f5f5;
        color: #171717;
    }

    .customer-profile-card {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 25px;
    }

    .profile-top {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .profile-avatar {
        width: 55px;
        height: 55px;
        background: #171717;
        color: #fff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 700;
    }

    .profile-name h4 {
        color: #171717;
        font-size: 18px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .profile-name span {
        color: #999;
        font-size: 12px;
    }

    .profile-information {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .information-item span {
        display: block;
        color: #999;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .information-item strong {
        color: #333;
        font-size: 13px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .history-panel {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 12px;
        overflow: hidden;
    }

    .history-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
    }

    .history-header h5 {
        color: #171717;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .history-header p {
        color: #999;
        font-size: 12px;
        margin: 0;
    }

    .history-table-wrapper {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .history-table thead th {
        background: #f8f8f8;
        color: #777;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 17px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .history-table tbody td {
        padding: 16px 17px;
        color: #555;
        font-size: 12px;
        border-bottom: 1px solid #f1f1f1;
        vertical-align: middle;
    }

    .history-table tbody tr:hover {
        background: #fafafa;
    }

    .booking-code {
        color: #171717;
        font-weight: 700;
    }

    .queue-number {
        display: inline-block;
        background: #f1f1f1;
        color: #333;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff5df;
        color: #9a6b12;
    }

    .status-sedang_dilayani {
        background: #e8f1ff;
        color: #3265a8;
    }

    .status-selesai {
        background: #e8f5ec;
        color: #34734a;
    }

    .status-dibatalkan {
        background: #fceaea;
        color: #a94442;
    }

    .history-empty {
        text-align: center;
        padding: 50px 20px !important;
        color: #999 !important;
    }

    .history-empty strong {
        display: block;
        color: #444;
        margin-bottom: 5px;
    }

    .history-pagination {
        padding: 18px 22px;
    }

    @media (max-width: 768px) {
        .customer-detail-page {
            padding: 15px;
        }

        .profile-information {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="customer-detail-page">

    {{-- Header --}}
    <div class="detail-heading">
        <div>
            <h3>Detail Pelanggan</h3>
            <p>Informasi pelanggan dan riwayat booking Demensi Studio.</p>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="back-button">
            ← Kembali
        </a>
    </div>

    {{-- Informasi Pelanggan --}}
    <div class="customer-profile-card">

        <div class="profile-top">

            <div class="profile-avatar">
                {{ strtoupper(substr($namaPelanggan, 0, 1)) }}
            </div>

            <div class="profile-name">
                <h4>{{ $namaPelanggan }}</h4>
                <span>Pelanggan Demensi Studio</span>
            </div>

        </div>

        <div class="profile-information">

            <div class="information-item">
                <span>Nama Pelanggan</span>
                <strong>{{ $namaPelanggan }}</strong>
            </div>

            <div class="information-item">
                <span>Nomor Telepon</span>
                <strong>{{ $no_hp }}</strong>
            </div>

            <div class="information-item">
                <span>Total Booking</span>
                <strong>{{ $booking->total() }} data pada halaman ini dan halaman lainnya</strong>
            </div>

        </div>

    </div>

    {{-- Riwayat Booking --}}
    <div class="history-panel">

        <div class="history-header">
            <h5>Riwayat Booking</h5>
            <p>Daftar seluruh booking yang tercatat menggunakan nomor telepon pelanggan ini.</p>
        </div>

        <div class="history-table-wrapper">

            <table class="history-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Nomor Antrean</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Barber</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($booking as $index => $item)

                        <tr>

                            <td>
                                {{ $booking->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="booking-code">
                                    {{ $item->kode_booking }}
                                </span>
                            </td>

                            <td>
                                <span class="queue-number">
                                    {{ $item->nomor_antrean ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                            </td>

                            <td>
                                {{ substr($item->jam, 0, 5) }}
                            </td>

                            <td>
                                {{ $item->barber?->user?->name ?? '-' }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $item->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="history-empty">
                                <strong>Belum Ada Riwayat Booking</strong>
                                Belum terdapat data booking untuk pelanggan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($booking->hasPages())
            <div class="history-pagination">
                {{ $booking->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
