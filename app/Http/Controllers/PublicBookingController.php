<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Barber;
use App\Models\BarberDayOff;
use App\Models\User;
use App\Notifications\BookingActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PublicBookingController extends Controller
{
    /**
     * Menampilkan halaman booking pelanggan.
     */
    public function create()
    {
        $barbers = Barber::with('user')
            ->where('status', 'aktif')
            ->get();

        return view('booking.create', compact('barbers'));
    }

    /**
     * Menyimpan booking baru dari pelanggan.
     */
    public function store(Request $request)
    {
        $jamTersedia = [];

        // Slot booking setiap satu jam.
        for ($jam = 10; $jam <= 21; $jam++) {
            $jamTersedia[] = sprintf('%02d:00', $jam);
        }

        // Validasi data pelanggan.
        $validated = $request->validate([
            'nama_customer' => [
                'required',
                'string',
                'max:255',
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],

            'barber_id' => [
                'required',
                'integer',
                'exists:barbers,id',
            ],

            'tanggal' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'jam' => [
                'required',
                'date_format:H:i',
                'in:' . implode(',', $jamTersedia),
            ],

            'catatan' => [
                'nullable',
                'string',
            ],
        ]);

        // Menolak booking pada waktu yang sudah lewat.
        $waktuBooking = Carbon::parse(
            $validated['tanggal'] . ' ' . $validated['jam']
        );

        if ($waktuBooking->lessThanOrEqualTo(now())) {
            throw ValidationException::withMessages([
                'jam' => 'Waktu booking tersebut sudah lewat.',
            ]);
        }

        // Memproses booking dalam transaksi database.
        $booking = DB::transaction(function () use ($validated) {

            // Mengunci data barber untuk mencegah
            // dua booking bersamaan pada barber yang sama.
            $barber = Barber::where('status', 'aktif')
                ->lockForUpdate()
                ->findOrFail($validated['barber_id']);

            // Memeriksa apakah barber sedang libur.
            $hariLibur = BarberDayOff::where(
                'barber_id',
                $barber->id
            )
                ->whereDate('tanggal', $validated['tanggal'])
                ->exists();

            if ($hariLibur) {
                throw ValidationException::withMessages([
                    'barber_id' => 'Barber sedang libur pada tanggal tersebut.',
                ]);
            }

            // Memeriksa apakah slot sudah dipesan.
            $slotTerisi = Booking::where(
                'barber_id',
                $barber->id
            )
                ->whereDate('tanggal', $validated['tanggal'])
                ->where('jam', $validated['jam'])
                ->where('status', '!=', 'dibatalkan')
                ->exists();

            if ($slotTerisi) {
                throw ValidationException::withMessages([
                    'jam' => 'Slot booking sudah dipesan. Silakan pilih jam lain.',
                ]);
            }

            // Mengambil booking pada tanggal yang sama.
            $bookingHariIni = Booking::whereDate(
                'tanggal',
                $validated['tanggal']
            );

            $nomorTerbesar = (int) (
                (clone $bookingHariIni)->max('nomor_antrean') ?? 0
            );

            $jumlahBooking = (clone $bookingHariIni)->count();

            // Membuat nomor sementara agar tidak bentrok
            // dengan unique nomor antrean.
            $offset = $nomorTerbesar + $jumlahBooking + 100;

            // Memindahkan nomor antrean lama ke nomor sementara.
            $bookingLama = (clone $bookingHariIni)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($bookingLama as $item) {
                $item->update([
                    'nomor_antrean' => $offset + $item->nomor_antrean,
                ]);
            }

            // Membuat kode booking unik.
            do {
                $kodeBooking = 'BK-' . strtoupper(Str::random(8));
            } while (Booking::where('kode_booking', $kodeBooking)->exists());

            // Menyimpan booking dengan nomor sementara.
            $bookingBaru = Booking::create([
                'kode_booking' => $kodeBooking,
                'nama_customer' => $validated['nama_customer'],
                'no_hp' => $validated['no_hp'],
                'barber_id' => $barber->id,
                'tanggal' => $validated['tanggal'],
                'jam' => $validated['jam'],
                'nomor_antrean' => $offset + $nomorTerbesar + 1,
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // Mengambil seluruh booking pada tanggal tersebut.
            // Booking aktif diurutkan berdasarkan jam.
            // Booking dibatalkan ditempatkan setelah booking aktif.
            $semuaBooking = Booking::whereDate(
                'tanggal',
                $validated['tanggal']
            )
                ->orderByRaw("CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END")
                ->orderBy('jam')
                ->orderBy('id')
                ->get();

            // Menyusun ulang nomor antrean.
            foreach ($semuaBooking as $index => $item) {
                $item->update([
                    'nomor_antrean' => $index + 1,
                ]);
            }

            return $bookingBaru->fresh();
        });

        // Mengirim notifikasi kepada seluruh akun Owner.
        $owners = User::where('role', 'owner')->get();

        foreach ($owners as $owner) {
            $owner->notify(
                new BookingActivityNotification(
                    'Booking Baru',
                    "Pelanggan {$booking->nama_customer} membuat booking dengan kode {$booking->kode_booking}.",
                    'booking_baru',
                    $booking->id
                )
            );
        }

        // Mengarahkan pelanggan kembali ke halaman booking.
        return redirect()
            ->route('booking.create')
            ->with('booking_success', [
                'kode_booking' => $booking->kode_booking,
                'nomor_antrean' => $booking->nomor_antrean,
                'tanggal' => $booking->tanggal->format('d-m-Y'),
                'jam' => substr($booking->jam, 0, 5),
            ])
            ->with('success', 'Booking berhasil dibuat.');
    }
}
