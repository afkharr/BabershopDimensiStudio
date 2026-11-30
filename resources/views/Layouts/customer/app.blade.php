<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#10100f">
    <meta name="description" content="@yield('meta', 'Booking haircut di Demensi Studio. Pilih barber dan jadwal yang sesuai.')">
    <title>@yield('title', 'Demensi Studio') · Hair Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;1,500;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
    <link rel="stylesheet" href="{{ asset('assets-customer/css/customer.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class')">
    <div class="ds-loader" id="ds-loader" aria-hidden="true">
        <div class="ds-loader-in"><strong>DEMENSI</strong><em>Your style. Our craft.</em><span class="ds-loader-bar"></span></div>
    </div>
    <script>try{if(sessionStorage.getItem('dsSeen')){document.getElementById('ds-loader').remove()}}catch(e){}</script>
    <div class="ds-curtain" id="ds-curtain" aria-hidden="true"></div>

    <nav class="ds-nav" id="ds-nav">
        <a class="ds-logo" href="{{ route('home') }}" aria-label="Demensi Studio — home">{{ strtoupper($studio->nama_studio ?? 'DEMENSI') }}<small>HAIR STUDIO · PEKANBARU</small></a>
        <div class="ds-nav-right">
            @if(request()->routeIs('home'))
                <a class="hide-m" href="#about">Studio</a>
                <a class="hide-m" href="#barbers">Barbers</a>
                <a class="hide-m" href="#experience">Experience</a>
                <a class="hide-m" href="#visit">Visit</a>
                <a class="hide-m" href="{{ route('booking.track') }}">Track</a>
            @else
                <a class="nav-back" href="{{ route('home') }}"><span aria-hidden="true">←</span> Back to home</a>
                @unless(request()->routeIs('booking.track*'))<a class="hide-m" href="{{ route('booking.track') }}">Track booking</a>@endunless
            @endif
            @unless(request()->routeIs('booking.create'))
                <a class="nav-book" href="{{ route('booking.create') }}">Book a chair <span aria-hidden="true">↗</span></a>
            @endunless
        </div>
    </nav>

    @yield('content')

    <footer class="ds-footer">
        <span><strong>{{ strtoupper($studio->nama_studio ?? 'DEMENSI STUDIO') }}</strong> — Hair, shaped with intention.</span>
        <nav><a href="{{ route('home') }}">Home</a><a href="{{ route('booking.create') }}">Book</a><a href="{{ route('booking.track') }}">Track booking</a></nav>
        <span>© {{ date('Y') }} · All rights reserved</span>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
    <script src="{{ asset('assets-customer/js/customer.js') }}"></script>
    @stack('scripts')
</body>
</html>
