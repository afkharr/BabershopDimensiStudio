@extends('Layouts.customer.app')

@section('title', 'Book Your Visit')

@push('styles')
    <style>
        /* ===== Booking page · Dimensi Studio (visual layer only; logic lives in the scripts below) ===== */
        .bk-hero {
            position: relative;
            overflow: hidden;
            background: var(--ink);
            color: var(--white);
            padding: 46px 5.8vw 120px;
            isolation: isolate
        }

        .bk-hero:before {
            content: "";
            position: absolute;
            width: min(60vw, 720px);
            aspect-ratio: 1;
            right: -12%;
            top: -30%;
            border-radius: 50%;
            border: 1px solid rgba(216, 255, 101, .2);
            box-shadow: inset 0 0 120px rgba(216, 255, 101, .06), 0 0 0 60px rgba(216, 255, 101, .025);
            z-index: -1
        }

        .bk-back {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 54px;
            padding: 11px 18px;
            border: 1px solid #44443f;
            border-radius: 99px;
            font-size: 10px;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #d0d0c8;
            transition: border-color .3s, color .3s, gap .3s var(--ease)
        }

        .bk-back:hover {
            border-color: var(--lime);
            color: var(--lime);
            gap: 16px
        }

        .bk-eyebrow {
            margin: 0 0 22px;
            font-size: 10px;
            letter-spacing: .24em;
            text-transform: uppercase;
            color: #9a9992
        }

        .bk-title {
            margin: 0;
            font-size: clamp(52px, 9vw, 128px);
            line-height: .88;
            letter-spacing: -.07em;
            font-weight: 600
        }

        .bk-title .l {
            display: block
        }

        .bk-title .it {
            font-family: var(--serif);
            font-style: italic;
            font-weight: 500;
            color: var(--lime);
            letter-spacing: -.05em
        }

        .bk-lead {
            max-width: 360px;
            margin: 30px 0 0;
            color: #a3a29b;
            font-size: 13px;
            line-height: 1.9
        }

        .booking-wrap {
            width: min(1240px, 90vw);
            margin: -70px auto 110px;
            position: relative;
            z-index: 5
        }

        .booking-shell {
            display: grid;
            grid-template-columns: 330px 1fr;
            background: #f8f7f3;
            border: 1px solid rgba(20, 20, 18, .1);
            box-shadow: 0 40px 110px rgba(15, 15, 12, .16);
            border-radius: 10px;
            overflow: hidden
        }

        /* progress rail */
        .booking-intro {
            position: relative;
            background: var(--lime);
            padding: 40px 34px
        }

        .rail {
            position: sticky;
            top: 96px
        }

        .booking-kicker {
            font-size: 9px;
            letter-spacing: .2em;
            text-transform: uppercase
        }

        .booking-intro h2 {
            margin: 36px 0 14px;
            font-size: clamp(32px, 3.2vw, 46px);
            line-height: .98;
            letter-spacing: -.065em;
            font-weight: 600
        }

        .booking-intro h2 span {
            font-family: var(--serif);
            font-style: italic;
            font-weight: 500
        }

        .booking-intro p {
            margin: 0 0 36px;
            font-size: 12px;
            line-height: 1.8;
            color: #3e432c
        }

        .steps {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0
        }

        .steps li {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 0;
            font-size: 10px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: rgba(16, 16, 15, .45);
            transition: color .4s
        }

        .steps li:not(:last-child):after {
            content: "";
            position: absolute;
            left: 14px;
            top: 42px;
            bottom: -14px;
            width: 1px;
            background: rgba(16, 16, 15, .25)
        }

        .steps i {
            flex: none;
            display: grid;
            place-items: center;
            width: 29px;
            height: 29px;
            border-radius: 50%;
            border: 1px solid currentColor;
            font: normal 600 10px var(--sans);
            letter-spacing: 0;
            transition: background .4s, color .4s, border-color .4s, transform .5s var(--ease)
        }

        .steps li.is-active {
            color: var(--ink)
        }

        .steps li.is-active i {
            background: var(--ink);
            color: var(--lime);
            border-color: var(--ink);
            transform: scale(1.12)
        }

        .steps li.is-done {
            color: var(--ink)
        }

        .steps li.is-done i {
            background: rgba(16, 16, 15, .1)
        }

        .steps li.is-done i:before {
            content: "✓"
        }

        .steps li.is-done i b {
            display: none
        }

        /* form */
        .booking-form {
            padding: 42px clamp(22px, 4.2vw, 64px) 30px;
            min-width: 0
        }

        .form-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 28px
        }

        .form-top h3 {
            margin: 0 0 8px;
            font-size: 24px;
            letter-spacing: -.05em
        }

        .form-top p {
            margin: 0;
            font-size: 12px;
            color: #85857d
        }

        .form-count {
            font: italic 20px var(--serif);
            color: #999
        }

        .form-section {
            border-top: 1px solid var(--line);
            padding: 30px 0;
            transition: opacity .5s var(--ease), filter .5s, transform .6s var(--ease)
        }

        .form-section.is-locked {
            opacity: .3;
            filter: grayscale(1);
            transform: translateY(8px);
            pointer-events: none
        }

        .form-section.just-unlocked {
            animation: unlock .8s var(--ease)
        }

        @keyframes unlock {
            from {
                opacity: .3;
                transform: translateY(18px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .section-heading {
            display: flex;
            gap: 14px;
            align-items: baseline;
            margin-bottom: 20px
        }

        .section-no {
            font-size: 9px;
            letter-spacing: .15em;
            color: #8b8b83
        }

        .section-heading h4 {
            margin: 0;
            font-size: 11px;
            letter-spacing: .12em;
            text-transform: uppercase
        }

        .field-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px
        }

        .field {
            min-width: 0
        }

        .field.full {
            grid-column: 1/-1
        }

        .field label {
            display: block;
            margin-bottom: 9px;
            font-size: 9px;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #77776f
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #d9d8d0;
            border-radius: 4px;
            background: #fff;
            font-size: 13px;
            color: #1a1a17;
            outline: none;
            transition: border-color .25s, box-shadow .25s
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(216, 255, 101, .55)
        }

        .field textarea {
            resize: vertical;
            min-height: 84px
        }

        .availability-message {
            margin: 10px 0 0;
            font-size: 11px;
            color: #85857d;
            line-height: 1.6
        }

        .availability-empty {
            grid-column: 1/-1;
            margin: 0;
            padding: 12px 0;
            font-size: 12px;
            color: #85857d
        }

        .alert-error {
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid #e6c7c0;
            border-radius: 4px;
            background: #f7e8e4;
            color: #8e3023;
            font-size: 12px
        }

        .error-message {
            margin: 6px 0 0;
            font-size: 11px;
            color: #b13b2b
        }

        /* date strip */
        .date-strip {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-bottom: 18px
        }

        .date-pill {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 14px 4px;
            border: 1px solid #d9d8d0;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            color: var(--ink);
            transition: transform .3s var(--ease), background .25s, border-color .25s, color .25s
        }

        .date-pill small {
            font-size: 8px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #85857d
        }

        .date-pill strong {
            font-size: 22px;
            letter-spacing: -.05em;
            font-weight: 600;
            line-height: 1
        }

        .date-pill em {
            font-style: normal;
            font-size: 9px;
            color: #85857d
        }

        .date-pill:hover {
            transform: translateY(-3px);
            border-color: var(--ink)
        }

        .date-pill.is-on {
            background: var(--ink);
            border-color: var(--ink);
            color: var(--lime)
        }

        .date-pill.is-on small,
        .date-pill.is-on em {
            color: #a3a29b
        }

        /* barber cards (JS builds: .barber-choice > input + label.barber-card > span/strong/small/img) */
        .barber-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 14px
        }

        .barber-choice {
            position: relative
        }

        .barber-choice input {
            position: absolute;
            opacity: 0;
            pointer-events: none
        }

        .barber-card {
            position: relative;
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: center;
            gap: 0 16px;
            padding: 14px;
            border: 1px solid #d9d8d0;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            overflow: hidden;
            transition: transform .35s var(--ease), border-color .3s, box-shadow .35s, background .3s
        }

        .barber-card:hover {
            transform: translateY(-3px);
            border-color: #9a9a90;
            box-shadow: 0 18px 40px rgba(16, 16, 15, .1)
        }

        .barber-card .barber-thumb {
            order: -1;
            grid-row: 1/span 3;
            width: 64px;
            height: 80px;
            border-radius: 5px;
            object-fit: cover;
            float: none;
            margin: 0;
            background: #d7d6cf
        }

        .barber-card .barber-num {
            font-size: 8px;
            letter-spacing: .18em;
            color: #8b8b83
        }

        .barber-card strong {
            font-size: 16px;
            letter-spacing: -.03em;
            line-height: 1.2;
            margin: 3px 0
        }

        .barber-card .barber-state {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 4px 0 0;
            font-size: 10px;
            color: #5f6b2a
        }

        .barber-card .barber-state:before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #8fb000
        }

        .barber-card.is-unavailable {
            opacity: .5;
            cursor: not-allowed;
            background: #f0efe9
        }

        .barber-card.is-unavailable:hover {
            transform: none;
            box-shadow: none;
            border-color: #d9d8d0
        }

        .barber-card.is-unavailable .barber-state {
            color: #a04435
        }

        .barber-card.is-unavailable .barber-state:before {
            background: #c25a49
        }

        .barber-choice input:checked+.barber-card {
            border-color: var(--ink);
            background: #fff;
            box-shadow: 0 0 0 1px var(--ink), 0 18px 40px rgba(16, 16, 15, .12)
        }

        .barber-choice input:checked+.barber-card:after {
            content: "✓";
            position: absolute;
            right: 10px;
            top: 10px;
            display: grid;
            place-items: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--lime);
            color: var(--ink);
            font-size: 11px;
            font-weight: 700
        }

        .barber-choice input:focus-visible+.barber-card {
            outline: 2px solid var(--ink);
            outline-offset: 3px
        }

        /* time chips (mirror the real <select id="jam">, which stays as the submitted field) */
        .sr-select {
            position: absolute !important;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
            overflow: hidden
        }

        .time-chips {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(88px, 1fr));
            gap: 9px
        }

        .time-chip {
            padding: 13px 6px;
            border: 1px solid #d9d8d0;
            border-radius: 99px;
            background: #fff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .04em;
            cursor: pointer;
            color: var(--ink);
            animation: chipIn .5s var(--ease) both;
            animation-delay: calc(var(--i, 0)*28ms);
            transition: background .25s, color .25s, border-color .25s, transform .3s var(--ease)
        }

        .time-chip:hover {
            border-color: var(--ink);
            transform: translateY(-2px)
        }

        .time-chip.is-on {
            background: var(--ink);
            border-color: var(--ink);
            color: var(--lime)
        }

        .time-chips .availability-empty {
            grid-column: 1/-1
        }

        @keyframes chipIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.96)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        /* reservation ticket */
        .review-card {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px 18px;
            padding: 28px 26px 26px;
            border-radius: 10px;
            background: var(--ink);
            color: var(--ivory);
            overflow: hidden
        }

        .review-card:before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 4px;
            background: var(--lime)
        }

        .review-card:after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: -90px;
            top: -110px;
            border: 1px solid rgba(216, 255, 101, .2);
            border-radius: 50%
        }

        .review-card>div {
            position: relative
        }

        .review-card span {
            display: block;
            margin-bottom: 8px;
            font-size: 8px;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: #85857e
        }

        .review-card strong {
            font-size: 17px;
            font-weight: 500;
            letter-spacing: -.03em;
            overflow-wrap: anywhere
        }

        .review-section {
            padding-bottom: 28px
        }

        .submit-row {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap
        }

        .submit-button {
            flex: 1 1 260px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 10px 10px 10px 28px;
            border: 0;
            border-radius: 99px;
            background: var(--lime);
            color: var(--ink);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .3s, transform .35s var(--ease), box-shadow .3s
        }

        .submit-button span:last-child {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--ink);
            color: var(--lime);
            font-size: 16px
        }

        .submit-button:hover:not(:disabled) {
            background: #fff;
            box-shadow: 0 0 0 1px var(--ink);
            transform: translateY(-2px)
        }

        .submit-button:disabled {
            background: #d9d8d0;
            color: #8b8b83;
            cursor: not-allowed
        }

        .submit-button:disabled span:last-child {
            background: #bdbcb3;
            color: #8b8b83
        }

        .submit-note {
            flex: 1 1 200px;
            margin: 0;
            font-size: 11px;
            color: #85857d;
            line-height: 1.7
        }

        .booking-end {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 34px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
            font-size: 9px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #85857d
        }

        .booking-end a {
            color: var(--ink);
            border-bottom: 1px solid
        }

        .booking-end a:hover {
            color: #5f6b2a
        }

        @media(max-width:900px) {
            .booking-shell {
                grid-template-columns: 1fr
            }

            .booking-intro {
                padding: 26px 24px
            }

            .rail {
                position: static
            }

            .booking-intro h2,
            .booking-intro p {
                display: none
            }

            .steps {
                grid-template-columns: repeat(4, 1fr)
            }

            .steps li {
                flex-direction: column;
                gap: 8px;
                padding: 0;
                text-align: center;
                font-size: 8px;
                letter-spacing: .1em
            }

            .steps li:not(:last-child):after {
                left: calc(50% + 20px);
                right: calc(-50% + 20px);
                top: 14px;
                bottom: auto;
                width: auto;
                height: 1px
            }

            .booking-kicker {
                margin-bottom: 20px
            }
        }

        @media(max-width:560px) {
            .bk-hero {
                padding: 34px 5vw 100px
            }

            .bk-back {
                margin-bottom: 38px
            }

            .bk-title {
                font-size: clamp(48px, 15vw, 76px)
            }

            .booking-wrap {
                width: 94vw;
                margin-top: -56px
            }

            .booking-form {
                padding: 28px 18px 22px
            }

            .field-grid,
            .barber-grid {
                grid-template-columns: 1fr
            }

            .date-strip {
                display: flex;
                overflow-x: auto;
                gap: 8px;
                margin: 0 -18px 18px;
                padding: 2px 18px 8px;
                scroll-snap-type: x mandatory;
                scrollbar-width: none
            }

            .date-strip::-webkit-scrollbar {
                display: none
            }

            .date-pill {
                flex: 0 0 68px;
                scroll-snap-align: start
            }

            .time-chips {
                grid-template-columns: repeat(3, 1fr)
            }

            .review-card {
                grid-template-columns: 1fr 1fr;
                padding: 24px 20px
            }

            .submit-row {
                flex-direction: column;
                align-items: stretch
            }

            .booking-end {
                flex-direction: column;
                gap: 10px
            }
        }
    
        /* Mobile-only refinement: keep the original booking design and behavior.
           Fix the oversized confirmation button shown on narrow screens. */
        @media (max-width: 560px) {
            .submit-row {
                gap: 16px;
                width: 100%;
                min-width: 0;
            }

            #booking-submit.submit-button {
                flex: 0 0 auto;
                width: 100%;
                min-width: 0;
                height: 64px;
                min-height: 64px;
                max-height: 64px;
                box-sizing: border-box;
                padding: 10px 10px 10px 20px;
                border-radius: 999px;
                font-size: 10px;
                line-height: 1.2;
                letter-spacing: .11em;
                overflow: hidden;
            }

            #booking-submit.submit-button span:first-child {
                display: block;
                min-width: 0;
                flex: 1 1 auto;
                white-space: normal;
                overflow-wrap: anywhere;
            }

            #booking-submit.submit-button span:last-child {
                flex: 0 0 42px;
                width: 42px;
                height: 42px;
                min-width: 42px;
                min-height: 42px;
            }

            .submit-note {
                flex: 0 0 auto;
                width: 100%;
                font-size: 11px;
            }
        }

        @media (max-width: 380px) {
            #booking-submit.submit-button {
                height: 58px;
                min-height: 58px;
                max-height: 58px;
                padding-left: 16px;
                font-size: 9px;
            }

            #booking-submit.submit-button span:last-child {
                flex-basis: 38px;
                width: 38px;
                height: 38px;
                min-width: 38px;
                min-height: 38px;
            }
        }

    </style>
@endpush

@section('content')
    <section class="bk-hero">
        <a class="bk-back" href="{{ route('home') }}"><span aria-hidden="true">←</span> Back to home</a>
        <p class="bk-eyebrow" data-hero-in>Dimensi Studio · The appointment experience</p>
        <h1 class="bk-title"><span class="l" data-split="hero">Reserve</span><span class="l it" data-split="hero">your
                chair.</span></h1>
        <p class="bk-lead" data-hero-in>Pilih tanggal, barber, dan jam. Empat langkah singkat, lalu datang dengan tenang.
        </p>
    </section>
    <main class="booking-wrap" id="booking">
        <div class="booking-shell">
            <aside class="booking-intro">
                <div class="rail">
                    <div class="booking-kicker">Your next appointment</div>
                    <h2>Good hair.<br><span>Good energy.</span></h2>
                    <p>Booking dibuat sederhana. Isi detail, pilih barber, dan tentukan jam yang paling pas untukmu.</p>
                    <ol class="steps" id="booking-steps" aria-label="Booking progress">
                        <li data-step="date"><i><b>1</b></i>Date</li>
                        <li data-step="barber"><i><b>2</b></i>Barber</li>
                        <li data-step="time"><i><b>3</b></i>Time</li>
                        <li data-step="details"><i><b>4</b></i>Details</li>
                    </ol>
                </div>
            </aside>
            <section class="booking-form">
                <div class="form-top">
                    <div>
                        <h3>Book an appointment</h3>
                        <p>Isi informasi berikut untuk mengamankan jadwal.</p>
                    </div><span class="form-count">Step by step</span>
                </div>
                <form action="{{ route('booking.store') }}" method="POST" id="customer-booking-form"
                    data-availability-url="{{ route('booking.availability') }}" data-old-barber="{{ old('barber_id') }}"
                    data-old-time="{{ old('jam') }}">
                    @csrf
                    @if($errors->any())
                        <div class="alert-error" role="alert">Periksa kembali data booking kamu. Ada bagian yang belum sesuai.
                        </div>
                    @endif

                    <div data-sec="date" class="form-section">
                        <div class="section-heading"><span class="section-no">01</span>
                            <h4>Choose your date</h4>
                        </div>
                        <div class="field-grid">
                            <div class="field full">
                                <div class="date-strip" id="date-strip" role="group" aria-label="Quick date picker"></div>
                                <label for="tanggal">Or choose another date</label>
                                <input id="tanggal" type="date" name="tanggal" min="{{ now()->toDateString() }}"
                                    value="{{ old('tanggal') }}" required aria-describedby="availability-message">
                                @error('tanggal')
                                <p class="error-message">{{ $message }}</p>@enderror
                                <p id="availability-message" class="availability-message" aria-live="polite">Pilih tanggal
                                    terlebih dahulu untuk melihat barber dan slot yang tersedia.</p>
                            </div>
                        </div>
                    </div>

                    <div data-sec="barber" class="form-section">
                        <div class="section-heading"><span class="section-no">02</span>
                            <h4>Choose your barber</h4>
                        </div>
                        <div class="barber-grid" id="barber-options" aria-live="polite">
                            <p class="availability-empty">Barber akan ditampilkan setelah tanggal dipilih.</p>
                        </div>
                        @error('barber_id')
                        <p class="error-message">{{ $message }}</p>@enderror
                    </div>

                    <div data-sec="time" class="form-section">
                        <div class="section-heading"><span class="section-no">03</span>
                            <h4>Select an available time</h4>
                        </div>
                        <div class="field-grid">
                            <div class="field full">
                                <label for="jam">Appointment time · WIB</label>
                                <select id="jam" name="jam" class="sr-select" tabindex="-1" aria-hidden="true" required
                                    disabled>
                                    <option value="">Pilih barber dan tanggal terlebih dahulu</option>
                                </select>
                                <div class="time-chips" id="time-chips" role="group" aria-label="Available times"></div>
                                @error('jam')
                                <p class="error-message">{{ $message }}</p>@enderror
                                <p class="availability-message" id="time-message">Slot booking menggunakan interval sesuai
                                    pengaturan studio.</p>
                            </div>
                        </div>
                    </div>

                    <div data-sec="details" class="form-section">
                        <div class="section-heading"><span class="section-no">04</span>
                            <h4>Your details</h4>
                        </div>
                        <div class="field-grid">
                            <div class="field">
                                <label for="nama_customer">Full name</label>
                                <input id="nama_customer" type="text" name="nama_customer" placeholder="Nama lengkap kamu"
                                    value="{{ old('nama_customer') }}" maxlength="255" autocomplete="name" required>
                                @error('nama_customer')
                                <p class="error-message">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label for="no_hp">WhatsApp number</label>
                                <input id="no_hp" type="tel" name="no_hp" placeholder="08xxxxxxxxxx"
                                    value="{{ old('no_hp') }}" maxlength="20" autocomplete="tel" required>
                                @error('no_hp')
                                <p class="error-message">{{ $message }}</p>@enderror
                            </div>
                            <div class="field full">
                                <label for="catatan">A note for your barber · optional</label>
                                <textarea id="catatan" name="catatan" rows="2"
                                    placeholder="Ada detail yang ingin disampaikan?">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                <p class="error-message">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div data-sec="review" class="form-section review-section">
                        <div class="section-heading"><span class="section-no">05</span>
                            <h4>Review your reservation</h4>
                        </div>
                        <div class="review-card" aria-live="polite">
                            <div><span>Date</span><strong id="review-date">Belum dipilih</strong></div>
                            <div><span>Barber</span><strong id="review-barber">Belum dipilih</strong></div>
                            <div><span>Time</span><strong id="review-time">Belum dipilih</strong></div>
                            <div><span>Customer</span><strong id="review-customer">Isi nama kamu</strong></div>
                        </div>
                    </div>

                    <div class="submit-row">
                        <button class="submit-button" type="submit" id="booking-submit" disabled>
                            <span>Confirm reservation</span><span aria-hidden="true">↗</span>
                        </button>
                        <p class="submit-note">Pastikan tanggal, barber, dan jam sudah sesuai sebelum konfirmasi.</p>
                    </div>
                </form>
                <div class="booking-end"><span>Take your time. We’ll take care of the details.</span><a
                        href="{{ route('home') }}">← Back to home</a></div>
            </section>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('customer-booking-form');
            if (!form) return;
            const dateInput = document.getElementById('tanggal');
            const barberGrid = document.getElementById('barber-options');
            const timeSelect = document.getElementById('jam');
            const availabilityMessage = document.getElementById('availability-message');
            const timeMessage = document.getElementById('time-message');
            const submitButton = document.getElementById('booking-submit');
            let oldBarber = form.dataset.oldBarber;
            let oldTime = form.dataset.oldTime;
            let barberData = [];
            let selectedBarber = null;

            const review = {
                date: document.getElementById('review-date'),
                barber: document.getElementById('review-barber'),
                time: document.getElementById('review-time'),
                customer: document.getElementById('review-customer')
            };

            const updateReview = () => {
                review.date.textContent = dateInput.value
                    ? new Date(dateInput.value + 'T00:00:00').toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })
                    : 'Belum dipilih';
                review.barber.textContent = selectedBarber ? selectedBarber.name : 'Belum dipilih';
                review.time.textContent = timeSelect.value || 'Belum dipilih';
                review.customer.textContent = document.getElementById('nama_customer').value.trim() || 'Isi nama kamu';
                submitButton.disabled = !(dateInput.value && selectedBarber && timeSelect.value);
            };

            const clearTime = (message = 'Pilih barber untuk melihat jam tersedia.') => {
                timeSelect.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = message;
                timeSelect.appendChild(option);
                timeSelect.disabled = true;
                selectedBarber = null;
                updateReview();
            };

            const renderSlots = (barber) => {
                selectedBarber = barber;
                timeSelect.innerHTML = '';
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = barber.slots.length ? 'Choose an available time' : 'Tidak ada slot tersedia';
                timeSelect.appendChild(placeholder);
                barber.slots.forEach((slot) => {
                    const option = document.createElement('option');
                    option.value = slot;
                    option.textContent = slot;
                    if (slot === oldTime) option.selected = true;
                    timeSelect.appendChild(option);
                });
                timeSelect.disabled = barber.slots.length === 0;
                timeMessage.textContent = barber.slots.length
                    ? `${barber.slots.length} slot tersedia untuk ${barber.name}.`
                    : 'Barber ini tidak memiliki slot kosong pada tanggal tersebut.';
                updateReview();
            };

            const renderBarbers = (list) => {
                barberGrid.replaceChildren();
                barberData = list;
                if (!list.length) {
                    const empty = document.createElement('p');
                    empty.className = 'availability-empty';
                    empty.textContent = 'Belum ada profil barber yang tersedia.';
                    barberGrid.appendChild(empty);
                    clearTime('Tidak ada barber tersedia');
                    return;
                }
                list.forEach((barber, index) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'barber-choice';
                    const input = document.createElement('input');
                    input.type = 'radio';
                    input.name = 'barber_id';
                    input.id = `barber-choice-${barber.id}`;
                    input.value = barber.id;
                    input.required = barber.available;
                    input.disabled = !barber.available;
                    const label = document.createElement('label');
                    label.className = 'barber-card' + (barber.available ? '' : ' is-unavailable');
                    label.htmlFor = input.id;
                    const number = document.createElement('span');
                    number.className = 'barber-num';
                    number.textContent = `BARBER / ${String(index + 1).padStart(2, '0')}`;
                    const name = document.createElement('strong');
                    name.textContent = barber.name;
                    const state = document.createElement('small');
                    state.className = 'barber-state';
                    state.textContent = barber.status_label;
                    label.append(number, name, state);
                    if (barber.photo) {
                        const image = document.createElement('img');
                        image.className = 'barber-thumb';
                        image.src = barber.photo;
                        image.alt = `Foto ${barber.name}`;
                        image.loading = 'lazy';
                        label.appendChild(image);
                    }
                    input.addEventListener('change', () => renderSlots(barber));
                    wrapper.append(input, label);
                    barberGrid.appendChild(wrapper);
                    if (String(barber.id) === String(oldBarber) && barber.available) {
                        input.checked = true;
                        renderSlots(barber);
                    }
                });
                if (!selectedBarber) clearTime('Pilih barber untuk melihat jam tersedia.');
            };

            const loadAvailability = async () => {
                if (!dateInput.value) return;
                availabilityMessage.textContent = 'Memeriksa jadwal barber dan slot...';
                barberGrid.innerHTML = '<p class="availability-empty">Memuat barber...</p>';
                clearTime('Memuat jam tersedia...');
                try {
                    const url = new URL(form.dataset.availabilityUrl, window.location.origin);
                    url.searchParams.set('tanggal', dateInput.value);
                    const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!response.ok) throw new Error('Tidak dapat memuat jadwal. Pilih tanggal lain atau muat ulang halaman.');
                    const data = await response.json();
                    renderBarbers(data.barbers || []);
                    availabilityMessage.textContent = `Jadwal ${dateInput.value}: ${data.opening}–${data.closing} WIB. Pilih barber yang tersedia.`;
                } catch (error) {
                    barberGrid.innerHTML = '';
                    const message = document.createElement('p');
                    message.className = 'availability-empty';
                    message.textContent = error.message;
                    barberGrid.appendChild(message);
                    availabilityMessage.textContent = error.message;
                }
            };

            dateInput.addEventListener('change', () => {
                selectedBarber = null;
                oldBarber = '';
                oldTime = '';
                form.dataset.oldBarber = '';
                form.dataset.oldTime = '';
                loadAvailability();
                updateReview();
            });
            timeSelect.addEventListener('change', updateReview);
            ['nama_customer', 'no_hp'].forEach((id) => document.getElementById(id).addEventListener('input', updateReview));

            if (dateInput.value) loadAvailability();
            else clearTime();
            updateReview();
        });
    </script>
    <script>
        /* Visual-only enhancements. They read/write the same inputs the booking logic above uses
           (date input, barber radios, #jam select) and never touch routes, fields or validation. */
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('customer-booking-form'); if (!form) return;
            const date = document.getElementById('tanggal'), jam = document.getElementById('jam');
            const strip = document.getElementById('date-strip'), chips = document.getElementById('time-chips');
            const steps = [...document.querySelectorAll('#booking-steps li')];
            const sec = (k) => form.querySelector('[data-sec="' + k + '"]');
            const fire = (el) => el.dispatchEvent(new Event('change', { bubbles: true }));
            const iso = (d) => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

            // 7-day quick picker
            const start = new Date((date.min || iso(new Date())) + 'T00:00:00');
            for (let i = 0; i < 7; i++) {
                const d = new Date(start); d.setDate(start.getDate() + i);
                const b = document.createElement('button'); b.type = 'button'; b.className = 'date-pill'; b.dataset.value = iso(d);
                b.innerHTML = '<small>' + (i === 0 ? 'Today' : d.toLocaleDateString('id-ID', { weekday: 'short' })) + '</small><strong>' + d.getDate() + '</strong><em>' + d.toLocaleDateString('id-ID', { month: 'short' }) + '</em>';
                b.addEventListener('click', () => { date.value = b.dataset.value; fire(date); });
                strip.appendChild(b);
            }

            // time chips mirror the select
            const buildChips = () => {
                chips.replaceChildren();
                const opts = [...jam.options].filter((o) => o.value);
                if (!opts.length) { const p = document.createElement('p'); p.className = 'availability-empty'; p.textContent = jam.options[0] ? jam.options[0].textContent : ''; chips.appendChild(p); return; }
                opts.forEach((o, i) => {
                    const b = document.createElement('button'); b.type = 'button'; b.className = 'time-chip'; b.textContent = o.value; b.style.setProperty('--i', i);
                    b.addEventListener('click', () => { jam.value = o.value; fire(jam); });
                    chips.appendChild(b);
                });
                mark();
            };
            const mark = () => {
                chips.querySelectorAll('.time-chip').forEach((c) => { const on = c.textContent === jam.value; c.classList.toggle('is-on', on); c.setAttribute('aria-pressed', on); });
                strip.querySelectorAll('.date-pill').forEach((c) => c.classList.toggle('is-on', c.dataset.value === date.value));
            };

            // progress + step unlocking
            const locked = { barber: true, time: true };
            const sync = () => {
                const done = {
                    date: !!date.value,
                    barber: !!form.querySelector('input[name="barber_id"]:checked'),
                    time: !!jam.value,
                    details: !!(document.getElementById('nama_customer').value.trim() && document.getElementById('no_hp').value.trim())
                };
                const active = ['date', 'barber', 'time', 'details'].find((k) => !done[k]);
                steps.forEach((li) => { const k = li.dataset.step; li.classList.toggle('is-done', done[k]); li.classList.toggle('is-active', k === active); });
                [['barber', done.date], ['time', done.barber]].forEach(([k, open]) => {
                    const el = sec(k); if (!el) return;
                    if (open && locked[k]) { locked[k] = false; el.classList.add('just-unlocked'); setTimeout(() => el.classList.remove('just-unlocked'), 900); }
                    if (!open) locked[k] = true;
                    el.classList.toggle('is-locked', !open);
                    open ? el.removeAttribute('inert') : el.setAttribute('inert', '');
                });
                mark();
            };
            new MutationObserver(() => { buildChips(); sync(); }).observe(jam, { childList: true, attributes: true });
            new MutationObserver(sync).observe(document.getElementById('barber-options'), { childList: true, subtree: true });
            form.addEventListener('change', sync); form.addEventListener('input', sync);
            buildChips(); sync();
        });
    </script>
@endpush