<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function index(Request $request)
    {
        // Mengambil data pelanggan dari tabel bookings.
        // Pelanggan dikelompokkan berdasarkan nomor HP.
        $query = Booking::query()
            ->select(
                'no_hp',
                DB::raw('MAX(nama_customer) as nama_customer'),
                DB::raw('COUNT(*) as total_booking'),
                DB::raw('MAX(tanggal) as booking_terakhir'),
                DB::raw('MAX(created_at) as terakhir_mendaftar')
            )
            ->whereNotNull('no_hp')
            ->where('no_hp', '!=', '')
            ->groupBy('no_hp');

        // Pencarian berdasarkan nama atau nomor HP.
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($builder) use ($search) {
                $builder->where('nama_customer', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        // Mengambil daftar pelanggan.
        $pelanggan = $query
            ->orderByDesc('terakhir_mendaftar')
            ->paginate(10)
            ->withQueryString();

        // Menghitung total pelanggan unik berdasarkan nomor HP.
        $totalPelanggan = Booking::whereNotNull('no_hp')
            ->where('no_hp', '!=', '')
            ->distinct('no_hp')
            ->count('no_hp');

        // Menghitung seluruh booking.
        $totalBooking = Booking::count();

        return view('admin.customers.index', compact(
            'pelanggan',
            'totalPelanggan',
            'totalBooking'
        ));
    }

    /**
     * Menampilkan riwayat booking pelanggan.
     */
    public function show($no_hp)
    {
        $booking = Booking::with('barber.user')
            ->where('no_hp', $no_hp)
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->paginate(10);

        $namaPelanggan = Booking::where('no_hp', $no_hp)
            ->value('nama_customer');

        if (!$namaPelanggan) {
            abort(404);
        }

        return view('admin.customers.show', compact(
            'booking',
            'namaPelanggan',
            'no_hp'
        ));
    }
}
