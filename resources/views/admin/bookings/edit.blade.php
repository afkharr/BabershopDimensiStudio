
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Booking</h4>
            <p class="text-muted small mb-0">
                Perbarui informasi booking pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.bookings.show', $booking->id) }}"
           class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Informasi Booking --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Informasi Booking</h6>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small">Kode Booking</label>
                    <div class="fw-semibold">
                        {{ $booking->kode_booking }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Nomor Antrean</label>
                    <div class="fw-semibold">
                        {{ $booking->nomor_antrean ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Nama Pelanggan</label>
                    <div class="fw-semibold">
                        {{ $booking->nama_customer }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Nomor HP</label>
                    <div class="fw-semibold">
                        {{ $booking->no_hp }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Tanggal Booking</label>
                    <div class="fw-semibold">
                        {{ $booking->tanggal }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Jam Booking</label>
                    <div class="fw-semibold">
                        {{ $booking->jam }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Barber</label>
                    <div class="fw-semibold">
                        {{ $booking->barber?->user?->name ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Status --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h6 class="fw-bold mb-2">Pengelolaan Status Booking</h6>
            <p class="text-muted small mb-4">
                Ubah status pelayanan pelanggan sesuai kondisi booking.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.bookings.update', $booking->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">
                        Status Booking
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select"
                            required>

                        <option value="menunggu"
                            {{ old('status', $booking->status) === 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="sedang_dilayani"
                            {{ old('status', $booking->status) === 'sedang_dilayani' ? 'selected' : '' }}>
                            Sedang Dilayani
                        </option>

                        <option value="selesai"
                            {{ old('status', $booking->status) === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                        <option value="dibatalkan"
                            {{ old('status', $booking->status) === 'dibatalkan' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>

                    <small class="text-muted">
                        Pilih status terbaru dari booking pelanggan.
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.bookings.show', $booking->id) }}"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
