
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking | Demensi Studio</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f5f3;
            color: #171717;
        }

        .navbar {
            height: 78px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #111;
            color: white;
        }

        .brand {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand small {
            display: block;
            color: #aaa;
            font-size: 9px;
            letter-spacing: 3px;
            font-weight: 500;
        }

        .nav-label {
            color: #ccc;
            font-size: 12px;
        }

        .hero {
            background: #111;
            color: white;
            padding: 65px 8% 85px;
        }

        .hero span {
            color: #aaa;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 54px);
            line-height: 1.15;
            font-weight: 800;
            margin: 17px 0 12px;
        }

        .hero p {
            color: #aaa;
            font-size: 14px;
            max-width: 480px;
            line-height: 1.8;
        }

        .booking-container {
            width: min(1100px, 88%);
            margin: -35px auto 70px;
            position: relative;
        }

        .booking-card {
            background: white;
            border: 1px solid #e9e9e9;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(0,0,0,.06);
        }

        .section-title {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .section-description {
            font-size: 12px;
            color: #999;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            background: white;
            color: #222;
        }

        .form-control:focus {
            border-color: #555;
        }

        .barber-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .barber-option {
            position: relative;
        }

        .barber-option input {
            position: absolute;
            opacity: 0;
        }

        .barber-card {
            display: block;
            padding: 18px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            cursor: pointer;
            transition: .2s;
        }

        .barber-card strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .barber-card span {
            color: #999;
            font-size: 11px;
        }

        .barber-option input:checked + .barber-card {
            border: 2px solid #171717;
            background: #f8f8f8;
            padding: 17px;
        }

        .barber-option input:disabled + .barber-card {
            opacity: .45;
            cursor: not-allowed;
        }

        .divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 30px 0;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            background: #171717;
            border: none;
            border-radius: 8px;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit-button:hover {
            background: #444;
        }

        .error-message {
            color: #c0392b;
            font-size: 11px;
            margin-top: 6px;
        }

        .alert-error {
            background: #fff0ef;
            border: 1px solid #f3d0cd;
            color: #a33;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .footer {
            background: #111;
            color: #999;
            padding: 25px 8%;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media(max-width: 650px) {
            .navbar {
                padding: 0 6%;
            }

            .hero {
                padding: 50px 6% 75px;
            }

            .booking-container {
                width: 92%;
            }

            .booking-card {
                padding: 22px 18px;
            }

            .form-grid,
            .barber-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar">
        <div class="brand">
            DIMENSI
            <small>HAIR STUDIO · EVO</small>
        </div>

        <div class="nav-label">
            <i class="bi bi-calendar-check"></i>
            Online Booking
        </div>
    </nav>

    {{-- Hero --}}
    <section class="hero">
        <span>Demensi Studio Experience</span>
        <h1>Your Style,<br>Our Craft.</h1>
        <p>
            Atur jadwal potong rambutmu dengan mudah.
            Pilih barber dan waktu yang sesuai dengan aktivitasmu.
        </p>
    </section>

    {{-- Form Booking --}}
    <main class="booking-container">

        <div class="booking-card">

            <h2 class="section-title">Booking Appointment</h2>
            <p class="section-description">
                Lengkapi informasi berikut untuk membuat jadwal booking.
            </p>

            {{-- Error Validasi --}}
            @if($errors->any())
                <div class="alert-error">
                    <strong>Booking belum dapat diproses.</strong>
                    <ul style="margin:8px 0 0 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST">
                @csrf

                {{-- Identitas Pelanggan --}}
                <h3 class="section-title">01. Informasi Pelanggan</h3>
                <p class="section-description">
                    Masukkan identitas yang dapat dihubungi.
                </p>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama_customer"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('nama_customer') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input
                            type="tel"
                            name="no_hp"
                            class="form-control"
                            placeholder="Contoh: 081234567890"
                            value="{{ old('no_hp') }}"
                            required
                        >
                    </div>

                </div>

                <hr class="divider">

                {{-- Pilihan Barber --}}
                <h3 class="section-title">02. Pilih Barber</h3>
                <p class="section-description">
                    Tentukan barber yang ingin melayani kamu.
                </p>

                <div class="barber-list">

                    @forelse($barbers as $barber)

                        <div class="barber-option">
                            <input
                                type="radio"
                                id="barber-{{ $barber->id }}"
                                name="barber_id"
                                value="{{ $barber->id }}"
                                {{ old('barber_id') == $barber->id ? 'checked' : '' }}
                                required
                            >

                            <label
                                for="barber-{{ $barber->id }}"
                                class="barber-card"
                            >
                                <strong>
                                    {{ $barber->user->name ?? 'Barber' }}
                                </strong>

                                <span>Barber Demensi Studio</span>
                            </label>
                        </div>

                    @empty

                        <p>Belum ada barber yang tersedia.</p>

                    @endforelse

                </div>

                <hr class="divider">

                {{-- Jadwal Booking --}}
                <h3 class="section-title">03. Pilih Jadwal</h3>
                <p class="section-description">
                    Studio beroperasi pukul 10.00 sampai 22.00 WIB.
                </p>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Tanggal Booking</label>
                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            min="{{ now()->toDateString() }}"
                            value="{{ old('tanggal') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Jam Booking</label>
                        <select
                            name="jam"
                            class="form-control"
                            required
                        >
                            <option value="">Pilih jam booking</option>

                            @for($jam = 10; $jam <= 21; $jam++)
                                @php
                                    $value = sprintf('%02d:00', $jam);
                                @endphp

                                <option
                                    value="{{ $value }}"
                                    {{ old('jam') == $value ? 'selected' : '' }}
                                >
                                    {{ $value }} WIB
                                </option>
                            @endfor

                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Catatan Tambahan (Opsional)</label>
                        <textarea
                            name="catatan"
                            class="form-control"
                            rows="3"
                            placeholder="Tambahkan catatan jika diperlukan..."
                        >{{ old('catatan') }}</textarea>
                    </div>

                </div>

                <button type="submit" class="submit-button">
                    KONFIRMASI BOOKING
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>

        </div>

    </main>

    {{-- Footer --}}
    <footer class="footer">
        <span>© {{ date('Y') }} DEMENSI STUDIO</span>
        <span>HAIR STUDIO · EVO</span>
    </footer>

</body>
</html>
