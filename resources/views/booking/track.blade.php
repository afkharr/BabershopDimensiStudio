
@extends('Layouts.customer.app')

@section('title', 'Track Booking')

@push('styles')
<style>
    /* Bagian atas halaman */
    .track-hero {
        background: #171714;
        color: #f7f6f2;
        padding: 75px 6vw 110px;
        position: relative;
        overflow: hidden;
    }

    .track-hero::after {
        content: "";
        position: absolute;
        width: 450px;
        height: 450px;
        border: 1px solid rgba(216, 255, 101, .15);
        border-radius: 50%;
        right: -120px;
        top: -200px;
    }

    .track-kicker {
        color: #d8ff65;
        font-size: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .track-title {
        font-size: clamp(48px, 8vw, 95px);
        line-height: .95;
        letter-spacing: -5px;
        margin: 22px 0;
        font-weight: 600;
    }

    .track-title em {
        color: #d8ff65;
        font-family: var(--serif);
        font-weight: 400;
    }

    .track-copy {
        max-width: 450px;
        color: #aaa;
        font-size: 13px;
        line-height: 1.8;
    }

    /* Bagian form tracking */
    .track-wrap {
        width: 90%;
        max-width: 850px;
        margin: -55px auto 100px;
        position: relative;
        z-index: 2;
    }

    .track-card {
        background: #f8f7f3;
        padding: 45px;
        border: 1px solid #e5e3db;
        border-radius: 8px;
        box-shadow: 0 25px 70px rgba(0, 0, 0, .12);
    }

    .track-card h2 {
        font-size: 25px;
        letter-spacing: -1px;
        margin: 0 0 8px;
        color: #171714;
    }

    .track-card > p {
        font-size: 12px;
        color: #888;
        margin-bottom: 30px;
    }

    /* Form input */
    .track-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .track-form label {
        display: block;
        font-size: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #666;
        margin-bottom: 10px;
    }

    .track-form input {
        width: 100%;
        padding: 15px;
        border: 1px solid #d9d8d0;
        border-radius: 4px;
        background: #fff;
        font-size: 13px;
        outline: none;
        transition: .3s;
    }

    .track-form input:focus {
        border-color: #171714;
        box-shadow: 0 0 0 3px rgba(216, 255, 101, .35);
    }

    .track-form button {
        grid-column: 1 / -1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 17px 22px;
        border: none;
        border-radius: 4px;
        background: #171714;
        color: #f7f6f2;
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        cursor: pointer;
        transition: .3s;
    }

    .track-form button:hover {
        background: #d8ff65;
        color: #171714;
    }

    /* Pesan error */
    .track-error {
        padding: 14px;
        margin-bottom: 22px;
        border: 1px solid #e6c7c0;
        border-radius: 4px;
        background: #f6e8e4;
        color: #8d3024;
        font-size: 12px;
    }

    /* Hasil pencarian booking */
    .track-result {
        margin-top: 30px;
        padding: 28px;
        background: #171714;
        color: #f7f6f2;
        border-left: 4px solid #d8ff65;
        border-radius: 4px;
    }

    .result-code {
        font-size: 26px;
        font-weight: 700;
        letter-spacing: 1px;
        margin: 12px 0 28px;
        color: #d8ff65;
    }

    .track-result-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .track-result-grid span {
        display: block;
        color: #999;
        font-size: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .track-result-grid strong {
        font-size: 14px;
        font-weight: 500;
    }

    .status-pill {
        display: inline-block;
        padding: 7px 12px;
        border: 1px solid #777;
        border-radius: 30px;
        font-size: 10px !important;
    }

    /* Tampilan HP */
    @media (max-width: 600px) {
        .track-hero {
            padding: 55px 5vw 90px;
        }

        .track-title {
            font-size: 52px;
        }

        .track-wrap {
            width: 94%;
        }

        .track-card {
            padding: 25px 20px;
        }

        .track-form {
            grid-template-columns: 1fr;
        }

        .track-form button {
            grid-column: 1;
        }

        .track-result {
            padding: 22px 18px;
        }

        .track-result-grid {
            grid-template-columns: 1fr 1fr;
            gap: 20px 12px;
        }

        .result-code {
            font-size: 21px;
        }
    }
</style>
@endpush

@section('content')

<!-- Bagian header -->
<section class="track-hero">
    <p class="track-kicker">Dimensi Studio · Booking Lookup</p>

    <h1 class="track-title">
        Track your<br>
        <em>booking.</em>
    </h1>

    <p class="track-copy">
        Pantau nomor antrean dan status booking kamu dengan mudah.
        Masukkan kode booking dan nomor WhatsApp yang digunakan
        saat melakukan reservasi.
    </p>
</section>

<!-- Bagian pencarian -->
<main class="track-wrap">
    <section class="track-card">

        <h2>Find your reservation</h2>
        <p>Masukkan informasi booking untuk melihat status reservasi kamu.</p>

        <!-- Pesan error -->
        @if($errors->has('tracking'))
            <div class="track-error" role="alert">
                {{ $errors->first('tracking') }}
            </div>
        @endif

        <!-- Form pencarian -->
        <form class="track-form" action="{{ route('booking.track.search') }}" method="POST">
            @csrf

            <div>
                <label for="kode_booking">Kode Booking</label>
                <input
                    type="text"
                    id="kode_booking"
                    name="kode_booking"
                    value="{{ old('kode_booking') }}"
                    placeholder="Contoh: BK-XXXXXXXX"
                    maxlength="30"
                    required
                >
            </div>

            <div>
                <label for="no_hp">Nomor WhatsApp</label>
                <input
                    type="tel"
                    id="no_hp"
                    name="no_hp"
                    placeholder="08xxxxxxxxxx"
                    maxlength="20"
                    required
                >
            </div>

            <button type="submit">
                <span>Cari Booking Saya</span>
                <span>↗</span>
            </button>
        </form>

        <!-- Hasil pencarian -->
        @if($booking)

            @php
                $statusLabel = [
                    'menunggu' => 'Menunggu Antrean',
                    'sedang_dilayani' => 'Sedang Dilayani',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ][$booking->status] ?? ucfirst($booking->status);
            @endphp

            <div class="track-result" role="status">

                <span class="track-kicker">Reservation Found</span>

                <div class="result-code">
                    {{ $booking->kode_booking }}
                </div>

                <div class="track-result-grid">

                    <div>
                        <span>Nomor Antrean</span>
                        <strong>
                            {{ str_pad($booking->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                        </strong>
                    </div>

                    <div>
                        <span>Status Booking</span>
                        <strong class="status-pill">
                            {{ $statusLabel }}
                        </strong>
                    </div>

                    <div>
                        <span>Tanggal & Jam</span>
                        <strong>
                            {{ $booking->tanggal->format('d M Y') }}
                            ·
                            {{ substr((string) $booking->jam, 0, 5) }}
                        </strong>
                    </div>

                    <div>
                        <span>Barber</span>
                        <strong>
                            {{ $booking->barber->user->name ?? 'Dimensi Barber' }}
                        </strong>
                    </div>

                </div>
            </div>

        @endif

    </section>
</main>

@endsection
