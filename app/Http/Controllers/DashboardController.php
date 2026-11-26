<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Barber;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function index()
    {
        // Tanggal dan waktu saat ini
        $hariIni = Carbon::today();
        $waktuSekarang = Carbon::now();

        // ==========================================
        // STATISTIK BOOKING HARI INI
        // ==========================================

        // Total seluruh booking hari ini
        $totalBooking = Booking::whereDate('tanggal', $hariIni)
            ->count();

        // Booking yang masih menunggu atau sedang dilayani
        $totalAntrean = Booking::whereDate('tanggal', $hariIni)
            ->whereIn('status', ['menunggu', 'sedang_dilayani'])
            ->count();

        // Booking yang sudah selesai
        $totalSelesai = Booking::whereDate('tanggal', $hariIni)
            ->where('status', 'selesai')
            ->count();

        // Jumlah barber dengan status aktif
        $totalBarberAktif = Barber::where('status', 'aktif')
            ->count();


        // ==========================================
        // JADWAL BOOKING BERIKUTNYA
        // ==========================================

        $jadwalBerikutnya = Booking::with('barber.user')
            ->whereDate('tanggal', $hariIni)
            ->where('status', 'menunggu')
            ->whereTime('jam', '>=', $waktuSekarang->format('H:i:s'))
            ->orderBy('jam', 'asc')
            ->take(5)
            ->get();


        // ==========================================
        // BOOKING TERBARU
        // ==========================================

        $bookingTerbaru = Booking::with('barber.user')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();


        // ==========================================
        // AKTIVITAS BOOKING 7 HARI TERAKHIR
        // ==========================================

        $tanggalMulai = $hariIni->copy()->subDays(6);

        // Mengambil jumlah booking berdasarkan tanggal
        $dataAktivitas = Booking::whereBetween('tanggal', [
                $tanggalMulai->toDateString(),
                $hariIni->toDateString()
            ])
            ->selectRaw('tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->tanggal)->toDateString();
            });

        // Menyiapkan data untuk grafik
        $aktivitasBooking = collect();

        foreach (CarbonPeriod::create($tanggalMulai, $hariIni) as $tanggal) {

            $tanggalKey = $tanggal->toDateString();

            // Jika tidak ada booking, jumlahnya menjadi 0
            $jumlahBooking = $dataAktivitas->get($tanggalKey)->total ?? 0;

            $aktivitasBooking->push([
                'tanggal' => $tanggal->translatedFormat('D'),
                'jumlah' => $jumlahBooking,
            ]);
        }

        // Nilai tertinggi untuk menentukan tinggi grafik
        $maksimalAktivitas = max(
            1,
            $aktivitasBooking->max('jumlah')
        );


        // ==========================================
        // MENAMPILKAN DASHBOARD
        // ==========================================

        return view('admin.dashboard', compact(
            'totalBooking',
            'totalAntrean',
            'totalSelesai',
            'totalBarberAktif',
            'jadwalBerikutnya',
            'bookingTerbaru',
            'aktivitasBooking',
            'maksimalAktivitas'
        ));
    }
}
