<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Barber;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // ==========================================
    // HALAMAN LAPORAN
    // ==========================================

    public function index(Request $request)
    {
        $data = $this->getReportData($request);

        return view('admin.reports.index', $data);
    }


    // ==========================================
    // EXPORT PDF
    // ==========================================

    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);

        $pdf = Pdf::loadView('admin.reports.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan-Demensi-Studio-' .
                $data['tanggalMulai']->format('Y-m-d') . '-' .
                $data['tanggalSelesai']->format('Y-m-d') . '.pdf'
        );
    }


    // ==========================================
    // PENGAMBILAN DATA LAPORAN
    // ==========================================

    private function getReportData(Request $request)
    {
        // Mengambil periode laporan yang dipilih.
        $periode = $request->periode ?? 'bulan_ini';

        // Menentukan rentang tanggal laporan.
        if ($periode === 'hari_ini') {
            $tanggalMulai = Carbon::today();
            $tanggalSelesai = Carbon::today();
        } elseif ($periode === 'minggu_ini') {
            $tanggalMulai = Carbon::now()->startOfWeek();
            $tanggalSelesai = Carbon::now()->endOfWeek();
        } elseif ($periode === 'custom') {
            $request->validate([
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            ]);

            $tanggalMulai = Carbon::parse($request->tanggal_mulai);
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai);
        } else {
            $periode = 'bulan_ini';
            $tanggalMulai = Carbon::now()->startOfMonth();
            $tanggalSelesai = Carbon::now()->endOfMonth();
        }

        $mulai = $tanggalMulai->toDateString();
        $selesai = $tanggalSelesai->toDateString();

        // Mengambil booking sesuai periode.
        $query = Booking::whereBetween('tanggal', [$mulai, $selesai]);

        // Ringkasan jumlah booking.
        $totalBooking = (clone $query)->count();

        $totalMenunggu = (clone $query)
            ->where('status', 'menunggu')
            ->count();

        $totalDilayani = (clone $query)
            ->where('status', 'sedang_dilayani')
            ->count();

        $totalSelesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        $totalDibatalkan = (clone $query)
            ->where('status', 'dibatalkan')
            ->count();


        // ==========================================
        // TREN BOOKING
        // ==========================================

        $dataTren = (clone $query)
            ->selectRaw('tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->tanggal)->toDateString();
            });

        $trenBooking = collect();

        $jumlahHari = $tanggalMulai->diffInDays($tanggalSelesai) + 1;

        if ($periode === 'hari_ini') {
            $jenisTren = 'hari';
        } elseif ($periode === 'minggu_ini') {
            $jenisTren = 'hari';
        } elseif ($periode === 'bulan_ini') {
            $jenisTren = 'minggu';
        } else {
            $jenisTren = $jumlahHari <= 7 ? 'hari' : 'minggu';
        }

        // Tren per hari.
        if ($jenisTren === 'hari') {

            $rentangTanggal = CarbonPeriod::create(
                $tanggalMulai,
                $tanggalSelesai
            );

            foreach ($rentangTanggal as $tanggal) {
                $tanggalKey = $tanggal->toDateString();

                $trenBooking->push([
                    'tanggal' => $tanggal->translatedFormat('D, d M'),
                    'total' => $dataTren->get($tanggalKey)->total ?? 0,
                ]);
            }
        } else {

            // Tren per minggu.
            $awalMinggu = $tanggalMulai->copy();

            $nomorMinggu = 1;

            while ($awalMinggu->lte($tanggalSelesai)) {

                $akhirMinggu = $awalMinggu->copy()->addDays(6);

                if ($akhirMinggu->gt($tanggalSelesai)) {
                    $akhirMinggu = $tanggalSelesai->copy();
                }

                $totalMinggu = 0;

                $rentangMinggu = CarbonPeriod::create(
                    $awalMinggu,
                    $akhirMinggu
                );

                foreach ($rentangMinggu as $tanggal) {
                    $tanggalKey = $tanggal->toDateString();

                    $totalMinggu += $dataTren->get($tanggalKey)->total ?? 0;
                }

                $trenBooking->push([
                    'tanggal' => 'Minggu ' . $nomorMinggu,
                    'total' => $totalMinggu,
                ]);

                $awalMinggu = $akhirMinggu->copy()->addDay();

                $nomorMinggu++;
            }
        }


        // ==========================================
        // PERFORMA BARBER
        // ==========================================

        $dataPerforma = Booking::whereBetween('tanggal', [$mulai, $selesai])
            ->selectRaw('
                barber_id,
                COUNT(*) as total_booking,
                SUM(CASE WHEN status = "selesai" THEN 1 ELSE 0 END) as total_selesai,
                SUM(CASE WHEN status = "dibatalkan" THEN 1 ELSE 0 END) as total_dibatalkan
            ')
            ->groupBy('barber_id')
            ->get()
            ->keyBy('barber_id');

        $performaBarber = Barber::with('user')
            ->get()
            ->map(function ($barber) use ($dataPerforma) {

                $data = $dataPerforma->get($barber->id);

                return [
                    'nama' => $barber->user->name ?? 'Barber',
                    'total_booking' => $data->total_booking ?? 0,
                    'total_selesai' => $data->total_selesai ?? 0,
                    'total_dibatalkan' => $data->total_dibatalkan ?? 0,
                ];
            });


        // Mengembalikan seluruh data laporan.
        return compact(
            'periode',
            'tanggalMulai',
            'tanggalSelesai',
            'totalBooking',
            'totalMenunggu',
            'totalDilayani',
            'totalSelesai',
            'totalDibatalkan',
            'trenBooking',
            'performaBarber'
        );
    }
}
