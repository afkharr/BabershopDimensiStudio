<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Booking;
use Carbon\Carbon;

class BarberDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Mengambil profil barber berdasarkan akun yang sedang login.
        $barber = Barber::where('user_id', $user->id)->first();

        $today = Carbon::today();
        $now = Carbon::now();

        // Default jika akun belum memiliki profil barber.
        $bookingHariIni = collect();
        $bookingMenunggu = collect();
        $bookingSelesai = collect();
        $bookingBerikutnya = null;

        if ($barber) {
            // Semua booking milik barber untuk hari ini.
            $bookingHariIni = Booking::where('barber_id', $barber->id)
                ->whereDate('tanggal', $today)
                ->orderBy('jam')
                ->get();

            // Booking yang masih perlu ditangani.
            $bookingMenunggu = Booking::where('barber_id', $barber->id)
                ->whereDate('tanggal', $today)
                ->whereIn('status', ['menunggu', 'sedang_dilayani'])
                ->orderBy('jam')
                ->get();

            // Booking yang sudah selesai hari ini.
            $bookingSelesai = Booking::where('barber_id', $barber->id)
                ->whereDate('tanggal', $today)
                ->where('status', 'selesai')
                ->count();

            // Booking berikutnya yang belum selesai atau dibatalkan.
            $bookingBerikutnya = Booking::where('barber_id', $barber->id)
                ->whereDate('tanggal', $today)
                ->whereIn('status', ['menunggu', 'sedang_dilayani'])
                ->where('jam', '>=', $now->format('H:i:s'))
                ->orderBy('jam')
                ->first();
        }

        return view('barber.dashboard', compact(
            'barber',
            'bookingHariIni',
            'bookingMenunggu',
            'bookingSelesai',
            'bookingBerikutnya'
        ));
    }
}
