
@extends('Layouts.admin.app')

@section('title', 'Data Pelanggan')

@section('content')

<style>
    .customer-page {
        padding: 25px;
    }

    .customer-heading {
        margin-bottom: 25px;
    }

    .customer-heading h3 {
        font-size: 24px;
        font-weight: 750;
        color: #171717;
        margin-bottom: 7px;
    }

    .customer-heading p {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    .customer-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .customer-stat-card {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 12px;
        padding: 22px;
    }

    .customer-stat-card span {
        display: block;
        color: #888;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .customer-stat-card h3 {
        font-size: 27px;
        font-weight: 750;
        color: #171717;
        margin: 0;
    }

    .customer-panel {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 12px;
        overflow: hidden;
    }

    .customer-panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .customer-panel-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: #171717;
        margin: 0 0 5px;
    }

    .customer-panel-header p {
        font-size: 12px;
        color: #999;
        margin: 0;
    }

    .customer-search {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .customer-search input {
        min-width: 230px;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 12px;
        outline: none;
    }

    .customer-search input:focus {
        border-color: #777;
    }

    .customer-search button {
        background: #171717;
        color: #fff;
        border: none;
        border-radius: 7px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 600;
    }

    .customer-search a {
        display: inline-flex;
        align-items: center;
        padding: 9px 13px;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        color: #555;
        font-size: 12px;
        text-decoration: none;
    }

    .customer-table-wrapper {
        overflow-x: auto;
    }

    .customer-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .customer-table thead th {
        background: #f8f8f8;
        color: #777;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 18px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .customer-table tbody td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f1f1;
        font-size: 12px;
        color: #555;
        vertical-align: middle;
    }

    .customer-table tbody tr:hover {
        background: #fafafa;
    }

    .customer-name {
        color: #171717;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .customer-phone {
        color: #888;
        font-size: 11px;
    }

    .booking-count {
        display: inline-block;
        background: #f1f1f1;
        color: #333;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .customer-detail-btn {
        display: inline-block;
        background: #171717;
        color: #fff;
        padding: 8px 13px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .customer-detail-btn:hover {
        background: #444;
        color: #fff;
    }

    .customer-empty {
        text-align: center;
        padding: 55px 20px !important;
        color: #999 !important;
    }

    .customer-empty strong {
        display: block;
        color: #444;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .customer-pagination {
        padding: 18px 22px;
    }

    @media (max-width: 768px) {
        .customer-page {
            padding: 15px;
        }

        .customer-stats {
            grid-template-columns: 1fr;
        }

        .customer-panel-header {
            align-items: flex-start;
        }

        .customer-search {
            width: 100%;
        }

        .customer-search input {
            min-width: 0;
            flex: 1;
        }
    }
</style>

<div class="customer-page">

    {{-- Header --}}
    <div class="customer-heading">
        <h3>Data Pelanggan</h3>
        <p>Kelola informasi pelanggan dan lihat riwayat booking Demensi Studio.</p>
    </div>

    {{-- Statistik --}}
    <div class="customer-stats">

        <div class="customer-stat-card">
            <span>Total Pelanggan</span>
            <h3>{{ number_format($totalPelanggan) }}</h3>
        </div>

        <div class="customer-stat-card">
            <span>Total Booking</span>
            <h3>{{ number_format($totalBooking) }}</h3>
        </div>

    </div>

    {{-- Tabel Pelanggan --}}
    <div class="customer-panel">

        <div class="customer-panel-header">
            <div>
                <h5>Daftar Pelanggan</h5>
                <p>Informasi pelanggan berdasarkan nomor telepon.</p>
            </div>

            <form action="{{ route('admin.customers.index') }}"
                  method="GET"
                  class="customer-search">

                <input
                    type="text"
                    name="q"
                    placeholder="Cari nama atau nomor HP..."
                    value="{{ request('q') }}"
                >

                <button type="submit">Cari</button>

                @if(request('q'))
                    <a href="{{ route('admin.customers.index') }}">
                        Reset
                    </a>
                @endif

            </form>
        </div>

        <div class="customer-table-wrapper">
            <table class="customer-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Nomor Telepon</th>
                        <th>Total Booking</th>
                        <th>Booking Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pelanggan as $index => $item)

                        <tr>
                            <td>
                                {{ $pelanggan->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $item->nama_customer }}
                                </div>
                                <div class="customer-phone">
                                    Pelanggan Demensi Studio
                                </div>
                            </td>

                            <td>
                                {{ $item->no_hp }}
                            </td>

                            <td>
                                <span class="booking-count">
                                    {{ $item->total_booking }} Booking
                                </span>
                            </td>

                            <td>
                                @if($item->booking_terakhir)
                                    {{ \Carbon\Carbon::parse($item->booking_terakhir)->translatedFormat('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.customers.show', $item->no_hp) }}"
                                   class="customer-detail-btn">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="customer-empty">
                                <strong>Belum Ada Data Pelanggan</strong>
                                Data pelanggan akan muncul setelah terdapat booking.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($pelanggan->hasPages())
            <div class="customer-pagination">
                {{ $pelanggan->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
