<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Barber;
use App\Models\BarberDayOff;
use App\Models\StudioSetting;
use App\Models\User;
use App\Notifications\BookingActivityNotification;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicBookingController extends Controller
{
    /**
     * Halaman form booking pelanggan.
     */
    public function create()
    {
        $barbers = Barber::with('user')
            ->whereIn('status', ['aktif', 'cuti'])
            ->orderBy('id')
            ->get();

        return view('booking.create', compact('barbers'));
    }

    /**
     * Mengirim barber dan slot yang tersedia untuk tanggal pilihan.
     * Format JSON disesuaikan dengan JavaScript pada booking.create.
     */
    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $tanggal = Carbon::parse($validated['tanggal'])->toDateString();
        $studio = StudioSetting::first();

        $jamBuka = substr((string) ($studio?->jam_buka ?? '10:00:00'), 0, 5);
        $jamTutup = substr((string) ($studio?->jam_tutup ?? '22:00:00'), 0, 5);
        $interval = max(1, (int) ($studio?->interval_booking ?? 60));

        $awal = Carbon::createFromFormat('H:i', $jamBuka);
        $akhir = Carbon::createFromFormat('H:i', $jamTutup);
        $slots = [];

        while ($awal->copy()->addMinutes($interval)->lte($akhir)) {
            $slot = $awal->format('H:i');

            if (
                $tanggal !== now()->toDateString()
                || Carbon::parse($tanggal . ' ' . $slot)->gt(now())
            ) {
                $slots[] = $slot;
            }

            $awal->addMinutes($interval);
        }

        $barbers = Barber::with('user')
            ->whereIn('status', ['aktif', 'cuti'])
            ->orderBy('id')
            ->get();

        $result = $barbers->map(function (Barber $barber) use ($tanggal, $slots) {
            $isDayOff = BarberDayOff::where('barber_id', $barber->id)
                ->whereDate('tanggal', $tanggal)
                ->exists();

            $bookedTimes = Booking::where('barber_id', $barber->id)
                ->whereDate('tanggal', $tanggal)
                ->where('status', '!=', 'dibatalkan')
                ->pluck('jam')
                ->map(fn ($time) => substr((string) $time, 0, 5))
                ->all();

            $availableSlots = $barber->status === 'aktif' && !$isDayOff
                ? array_values(array_diff($slots, $bookedTimes))
                : [];

            $name = $barber->user?->name ?? 'Demensi Barber';
            $photo = $barber->photo
                ? Storage::disk('public')->url($barber->photo)
                : null;

            if ($barber->status === 'cuti') {
                $statusLabel = 'Sedang cuti';
            } elseif ($isDayOff) {
                $statusLabel = 'Libur pada tanggal ini';
            } elseif (count($availableSlots)) {
                $statusLabel = count($availableSlots) . ' slot tersedia';
            } else {
                $statusLabel = 'Jadwal penuh';
            }

            return [
                'id' => $barber->id,
                'name' => $name,
                'photo' => $photo,
                'description' => $barber->description,
                'available' => count($availableSlots) > 0,
                'status_label' => $statusLabel,
                'slots' => $availableSlots,
            ];
        });

        return response()->json([
            'date' => $tanggal,
            'opening' => $jamBuka,
            'closing' => $jamTutup,
            'interval' => $interval,
            'barbers' => $result,
        ]);
    }

    /**
     * Menyimpan booking pelanggan tanpa akun.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_customer' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'barber_id' => ['required', 'integer', 'exists:barbers,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam' => ['required', 'date_format:H:i'],
            'catatan' => ['nullable', 'string'],
        ]);

        $bookingTime = Carbon::parse($validated['tanggal'] . ' ' . $validated['jam']);

        if ($bookingTime->lessThanOrEqualTo(now())) {
            throw ValidationException::withMessages([
                'jam' => 'Waktu booking tersebut sudah lewat.',
            ]);
        }

        $booking = DB::transaction(function () use ($validated) {
            // Lock barber untuk menserialisasi booking pada barber yang sama.
            $barber = Barber::where('status', 'aktif')
                ->lockForUpdate()
                ->findOrFail($validated['barber_id']);

            $studio = StudioSetting::first();
            $opening = substr((string) ($studio?->jam_buka ?? '10:00:00'), 0, 5);
            $closing = substr((string) ($studio?->jam_tutup ?? '22:00:00'), 0, 5);
            $interval = max(1, (int) ($studio?->interval_booking ?? 60));

            $start = Carbon::createFromFormat('H:i', $opening);
            $end = Carbon::createFromFormat('H:i', $closing);
            $validSlots = [];

            while ($start->copy()->addMinutes($interval)->lte($end)) {
                $validSlots[] = $start->format('H:i');
                $start->addMinutes($interval);
            }

            if (!in_array($validated['jam'], $validSlots, true)) {
                throw ValidationException::withMessages([
                    'jam' => 'Jam yang dipilih tidak sesuai jadwal operasional studio.',
                ]);
            }

            $dayOff = BarberDayOff::where('barber_id', $barber->id)
                ->whereDate('tanggal', $validated['tanggal'])
                ->exists();

            if ($dayOff) {
                throw ValidationException::withMessages([
                    'barber_id' => 'Barber sedang libur pada tanggal tersebut.',
                ]);
            }

            $slotTaken = Booking::where('barber_id', $barber->id)
                ->whereDate('tanggal', $validated['tanggal'])
                ->whereTime('jam', $validated['jam'])
                ->where('status', '!=', 'dibatalkan')
                ->exists();

            if ($slotTaken) {
                throw ValidationException::withMessages([
                    'jam' => 'Slot booking sudah dipesan. Silakan pilih jam lain.',
                ]);
            }

            // Nomor antrean global per studio dan tanggal, disusun menurut jam.
            $dayQuery = Booking::whereDate('tanggal', $validated['tanggal']);
            $maxQueue = (int) ((clone $dayQuery)->max('nomor_antrean') ?? 0);
            $count = (clone $dayQuery)->count();
            $temporaryBase = $maxQueue + $count + 100;

            $existingBookings = (clone $dayQuery)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($existingBookings as $existing) {
                $existing->update([
                    'nomor_antrean' => $temporaryBase + $existing->nomor_antrean,
                ]);
            }

            do {
                $bookingCode = 'BK-' . strtoupper(Str::random(8));
            } while (Booking::where('kode_booking', $bookingCode)->exists());

            $newBooking = Booking::create([
                'kode_booking' => $bookingCode,
                'nama_customer' => $validated['nama_customer'],
                'no_hp' => $validated['no_hp'],
                'barber_id' => $barber->id,
                'tanggal' => $validated['tanggal'],
                'jam' => $validated['jam'],
                'nomor_antrean' => $temporaryBase + $maxQueue + 1,
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $ordered = Booking::whereDate('tanggal', $validated['tanggal'])
                ->orderByRaw("CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END")
                ->orderBy('jam')
                ->orderBy('id')
                ->get();

            foreach ($ordered as $index => $item) {
                $item->update(['nomor_antrean' => $index + 1]);
            }

            return $newBooking->fresh();
        });

        // Notifikasi ke akun owner, tanpa mengganggu booking yang sudah tersimpan.
        try {
            $owners = User::where('role', 'owner')->get();

            foreach ($owners as $owner) {
                $owner->notify(new BookingActivityNotification(
                    'Booking Baru',
                    "Pelanggan {$booking->nama_customer} membuat booking dengan kode {$booking->kode_booking}.",
                    'booking_baru',
                    $booking->id
                ));
            }
        } catch (\Throwable $exception) {
            report($exception);
        }

        // Simpan ID di session untuk halaman konfirmasi setelah redirect.
        session()->put('booking_confirmation_id', $booking->id);

        return redirect()
            ->route('booking.confirmation')
            ->with('success', 'Booking berhasil dibuat.');
    }

    /**
     * Menampilkan bukti booking yang baru dibuat pada sesi pelanggan.
     */
    public function confirmation()
    {
        $bookingId = session('booking_confirmation_id');

        if (!$bookingId) {
            return redirect()
                ->route('booking.create')
                ->with('info', 'Silakan buat booking terlebih dahulu.');
        }

        $booking = Booking::with('barber.user')->find($bookingId);

        if (!$booking) {
            session()->forget('booking_confirmation_id');

            return redirect()
                ->route('booking.create')
                ->with('info', 'Data booking tidak ditemukan.');
        }

        return view('booking.confirmation', compact('booking'));
    }

    /**
     * Menampilkan halaman tracking. Hasil pencarian disimpan di session.
     */
    public function tracking()
    {
        $booking = null;
        $bookingId = session('booking_tracking_id');

        if ($bookingId) {
            $booking = Booking::with('barber.user')->find($bookingId);
        }

        return view('booking.track', compact('booking'));
    }

    /**
     * Mencari booking menggunakan kode dan nomor WhatsApp.
     */
    public function track(Request $request)
    {
        $validated = $request->validate([
            'kode_booking' => ['required', 'string', 'max:30'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);

        $booking = Booking::with('barber.user')
            ->where('kode_booking', strtoupper(trim($validated['kode_booking'])))
            ->where('no_hp', trim($validated['no_hp']))
            ->first();

        if (!$booking) {
            return redirect()
                ->route('booking.track')
                ->withErrors([
                    'tracking' => 'Kode booking atau nomor WhatsApp tidak cocok.',
                ])
                ->withInput($request->only('kode_booking'));
        }

        session()->put('booking_tracking_id', $booking->id);

        return redirect()->route('booking.track');
    }
}
