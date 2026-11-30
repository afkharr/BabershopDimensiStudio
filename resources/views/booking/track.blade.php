@extends('Layouts.customer.app')

@section('title', 'Track Booking')

@push('styles')
<style>
.track-hero{background:#11110f;color:#f7f6f2;padding:70px 6vw 105px;position:relative;overflow:hidden}.track-hero:after{content:"";position:absolute;width:48vw;height:48vw;border:1px solid rgba(216,255,101,.15);border-radius:50%;right:-12vw;top:-23vw}.track-kicker{font-size:10px;color:#d8ff65;letter-spacing:.2em;text-transform:uppercase}.track-title{font-size:clamp(50px,8vw,100px);line-height:.9;letter-spacing:-.08em;margin:20px 0}.track-title em{font-family:var(--serif);font-weight:400;color:var(--lime)}.track-copy{max-width:470px;color:#aaa;font-size:12px;line-height:1.9}.track-wrap{width:min(850px,90vw);margin:-50px auto 100px;position:relative;z-index:2}.track-card{background:#f8f7f3;padding:clamp(22px,4vw,45px);box-shadow:0 25px 80px #1112}.track-card h2{font-size:23px;letter-spacing:-.05em;margin:0 0 8px}.track-card>p{font-size:11px;color:#888;margin:0 0 25px}.track-form{display:grid;grid-template-columns:1fr 1fr;gap:15px}.track-form label{display:block;font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:#777;margin-bottom:8px}.track-form input{width:100%;padding:14px;border:1px solid #ddd;background:transparent;font-size:12px;outline:none}.track-form input:focus{border-color:#222}.track-form button{grid-column:1/-1;border:0;background:#171714;color:#f7f6f2;padding:16px;text-align:left;display:flex;justify-content:space-between;font-size:10px;letter-spacing:.12em;text-transform:uppercase;cursor:pointer}.track-result{margin-top:28px;padding:25px;background:#171714;color:#f7f6f2;border-left:3px solid var(--lime)}.track-result .result-code{font-size:25px;font-weight:800;letter-spacing:.05em;margin:8px 0 22px}.track-result-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}.track-result-grid span{display:block;color:#999;font-size:9px;letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px}.track-result-grid strong{font-size:13px}.status-pill{display:inline-block;padding:7px 10px;border:1px solid #555;font-size:9px;letter-spacing:.08em;text-transform:uppercase}.track-error{margin-bottom:20px;padding:13px;background:#f6e8e4;color:#8d3024;font-size:11px}
@media(max-width:560px){.track-hero{padding:55px 5vw 85px}.track-wrap{width:94vw}.track-form{grid-template-columns:1fr}.track-result-grid{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('content')
<section class="track-hero">
    <p class="track-kicker">Demensi Studio · Booking lookup</p>
    <h1 class="track-title">Stay in<br><em>the loop.</em></h1>
    <p class="track-copy">Cek antrean dan status booking tanpa perlu membuat akun. Masukkan kode booking dan nomor WhatsApp yang digunakan saat reservasi.</p>
</section>
<main class="track-wrap">
    <section class="track-card">
        <h2>Find your reservation</h2>
        <p>Data hanya ditampilkan jika kode booking dan nomor telepon cocok.</p>
        @if($errors->has('tracking'))
            <div class="track-error" role="alert">{{ $errors->first('tracking') }}</div>
        @endif
        <form class="track-form" action="{{ route('booking.track.search') }}" method="POST">
            @csrf
            <div><label for="kode_booking">Booking code</label><input id="kode_booking" name="kode_booking" value="{{ old('kode_booking') }}" placeholder="BK-XXXXXXXX" maxlength="30" required></div>
            <div><label for="no_hp">WhatsApp number</label><input id="no_hp" name="no_hp" type="tel" placeholder="08xxxxxxxxxx" maxlength="20" required></div>
            <button type="submit"><span>Find my booking</span><span>↗</span></button>
        </form>

        @if($booking)
            @php
                $statusLabel = [
                    'menunggu' => 'Menunggu antrean',
                    'sedang_dilayani' => 'Sedang dilayani',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ][$booking->status] ?? ucfirst($booking->status);
            @endphp
            <div class="track-result" role="status">
                <span class="track-kicker">Reservation found</span>
                <div class="result-code">{{ $booking->kode_booking }}</div>
                <div class="track-result-grid">
                    <div><span>Queue number</span><strong>{{ str_pad($booking->nomor_antrean, 3, '0', STR_PAD_LEFT) }}</strong></div>
                    <div><span>Status</span><strong class="status-pill">{{ $statusLabel }}</strong></div>
                    <div><span>Appointment</span><strong>{{ $booking->tanggal->format('d M Y') }} · {{ substr((string) $booking->jam, 0, 5) }}</strong></div>
                    <div><span>Barber</span><strong>{{ $booking->barber->user->name ?? 'Demensi Barber' }}</strong></div>
                </div>
            </div>
        @endif
    </section>
</main>
@endsection
