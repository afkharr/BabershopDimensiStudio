
@extends('Layouts.admin.app')

@section('title', 'Pengaturan Studio')

@section('content')

<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengaturan Studio</h4>
        <p class="text-muted mb-0">
            Kelola informasi dan operasional Demensi Studio.
        </p>
    </div>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Informasi Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- INFORMASI STUDIO --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-1">Informasi Studio</h5>
                <small class="text-muted">
                    Informasi utama yang ditampilkan pada halaman studio.
                </small>
            </div>

            <div class="card-body p-4">

                <div class="mb-3">
                    <label for="nama_studio" class="form-label fw-semibold">
                        Nama Studio
                    </label>

                    <input
                        type="text"
                        name="nama_studio"
                        id="nama_studio"
                        class="form-control"
                        value="{{ old('nama_studio', $setting->nama_studio) }}"
                        placeholder="Masukkan nama studio"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">
                        Deskripsi Studio
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-control"
                        rows="4"
                        placeholder="Ceritakan sedikit tentang Demensi Studio"
                    >{{ old('deskripsi', $setting->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="no_whatsapp" class="form-label fw-semibold">
                        Nomor WhatsApp
                    </label>

                    <input
                        type="text"
                        name="no_whatsapp"
                        id="no_whatsapp"
                        class="form-control"
                        value="{{ old('no_whatsapp', $setting->no_whatsapp) }}"
                        placeholder="Contoh: 6281234567890"
                    >

                    <small class="text-muted">
                        Gunakan kode negara Indonesia (62).
                    </small>
                </div>

                <div class="mb-0">
                    <label for="alamat" class="form-label fw-semibold">
                        Alamat Studio
                    </label>

                    <textarea
                        name="alamat"
                        id="alamat"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan alamat lengkap studio"
                    >{{ old('alamat', $setting->alamat) }}</textarea>
                </div>

            </div>
        </div>

        {{-- PENGATURAN OPERASIONAL --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-1">Pengaturan Operasional</h5>
                <small class="text-muted">
                    Atur jam operasional dan interval booking studio.
                </small>
            </div>

            <div class="card-body p-4">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="jam_buka" class="form-label fw-semibold">
                            Jam Buka
                        </label>

                        <input
                            type="time"
                            name="jam_buka"
                            id="jam_buka"
                            class="form-control"
                            value="{{ old('jam_buka', substr($setting->jam_buka, 0, 5)) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jam_tutup" class="form-label fw-semibold">
                            Jam Tutup
                        </label>

                        <input
                            type="time"
                            name="jam_tutup"
                            id="jam_tutup"
                            class="form-control"
                            value="{{ old('jam_tutup', substr($setting->jam_tutup, 0, 5)) }}"
                            required
                        >
                    </div>

                </div>

                <div class="mb-0">
                    <label for="interval_booking" class="form-label fw-semibold">
                        Interval Booking
                    </label>

                    <select
                        name="interval_booking"
                        id="interval_booking"
                        class="form-select"
                        required
                    >
                        <option value="30"
                            {{ old('interval_booking', $setting->interval_booking) == 30 ? 'selected' : '' }}>
                            30 Menit
                        </option>

                        <option value="60"
                            {{ old('interval_booking', $setting->interval_booking) == 60 ? 'selected' : '' }}>
                            60 Menit
                        </option>

                        <option value="90"
                            {{ old('interval_booking', $setting->interval_booking) == 90 ? 'selected' : '' }}>
                            90 Menit
                        </option>

                        <option value="120"
                            {{ old('interval_booking', $setting->interval_booking) == 120 ? 'selected' : '' }}>
                            120 Menit
                        </option>
                    </select>

                    <small class="text-muted">
                        Interval menentukan jarak waktu antar pilihan booking.
                    </small>
                </div>

            </div>
        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <button type="submit" class="btn btn-dark px-4">
                <i class="bi bi-save me-1"></i>
                Simpan Pengaturan
            </button>

        </div>

    </form>

</div>

@endsection
