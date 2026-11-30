@extends('Layouts.customer.app')

@section('title', 'Booking Confirmed')

@push('styles')
<style>
.confirm-hero{background:#11110f;color:#f7f6f2;padding:76px 6vw 115px;position:relative;overflow:hidden}.confirm-hero:after{content:"";position:absolute;width:55vw;height:55vw;border:1px solid rgba(216,255,101,.16);border-radius:50%;right:-15vw;top:-25vw}.confirm-kicker{font-size:10px;letter-spacing:.22em;text-transform:uppercase;color:#d8ff65}.confirm-title{font-size:clamp(48px,9vw,115px);line-height:.9;letter-spacing:-.08em;margin:22px 0 18px;position:relative;z-index:1}.confirm-title em{font-family:var(--serif);font-weight:400;color:var(--lime)}.confirm-copy{color:#aaa;font-size:13px;line-height:1.9;max-width:500px}.confirm-wrap{width:min(850px,90vw);margin:-55px auto 100px;position:relative;z-index:3}.confirm-card{background:#f8f7f3;padding:clamp(24px,5vw,55px);box-shadow:0 30px 90px #1112;border:1px solid #ddd}.confirm-label{font-size:9px;letter-spacing:.18em;color:#777;text-transform:uppercase}.confirm-code{font-size:clamp(28px,5vw,48px);letter-spacing:.04em;font-weight:800;margin:10px 0 30px}.confirm-data{display:grid;grid-template-columns:repeat(2,1fr);gap:18px;border-top:1px solid #ddd;padding-top:25px}.confirm-data span{display:block;font-size:9px;color:#888;text-transform:uppercase;letter-spacing:.12em;margin-bottom:7px}.confirm-data strong{font-size:14px}.queue-number{font-size:38px!important;letter-spacing:-.04em}.confirm-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:32px}.confirm-actions a{padding:15px 20px;background:#171714;color:#f7f6f2;font-size:10px;letter-spacing:.1em;text-transform:uppercase}.confirm-actions a.secondary{background:transparent;color:#171714;border:1px solid #ccc}
@media(max-width:560px){.confirm-data{grid-template-columns:1fr 1fr;gap:20px 12px}.confirm-hero{padding:60px 5vw 90px}.confirm-wrap{width:94vw}.confirm-actions a{flex:1;text-align:center}}
</style>
@endpush

@section('content')
<section class="confirm-hero">
    <p class="confirm-kicker">Demensi Studio · Reservation status</p>
    <h1 class="confirm-title">Your seat is<br><em>reserved.</em></h1>
    <p class="confirm-copy">Booking berhasil dibuat. Simpan kode dan nomor antrean ini, lalu tunjukkan saat datang ke studio.</p>
</section>
<main class="confirm-wrap">
    <article class="confirm-card">
        <span class="confirm-label">Your booking code</span>
        <h2 class="confirm-code">{{ $booking->kode_booking }}</h2>
        <div class="confirm-data">
            <div><span>Queue number</span><strong class="queue-number">{{ str_pad($booking->nomor_antrean, 3, '0', STR_PAD_LEFT) }}</strong></div>
            <div><span>Booking status</span><strong>{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</strong></div>
            <div><span>Customer</span><strong>{{ $booking->nama_customer }}</strong></div>
            <div><span>Barber</span><strong>{{ $booking->barber->user->name ?? 'Demensi Barber' }}</strong></div>
            <div><span>Date</span><strong>{{ $booking->tanggal->format('d F Y') }}</strong></div>
            <div><span>Time · WIB</span><strong>{{ substr((string) $booking->jam, 0, 5) }}</strong></div>
        </div>
        <div class="confirm-actions">
            <a href="{{ route('booking.track') }}">Track your booking ↗</a>
            <a class="secondary" href="{{ route('home') }}">Back to studio</a>
        </div>
    </article>
</main>
@endsection
