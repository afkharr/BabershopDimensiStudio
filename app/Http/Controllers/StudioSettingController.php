<?php

namespace App\Http\Controllers;

use App\Models\StudioSetting;
use Illuminate\Http\Request;

class StudioSettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan studio.
     */
    public function index()
    {
        // Mengambil pengaturan studio.
        // Jika belum ada data, buat data awal.
        $setting = StudioSetting::firstOrCreate(
            ['id' => 1],
            [
                'nama_studio' => 'Demensi Studio',
                'deskripsi' => null,
                'no_whatsapp' => null,
                'alamat' => null,
                'jam_buka' => '10:00:00',
                'jam_tutup' => '22:00:00',
                'interval_booking' => 60,
            ]
        );

        return view('admin.settings.index', compact('setting'));
    }

    /**
     * Menyimpan perubahan pengaturan studio.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_studio' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'no_whatsapp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'jam_buka' => 'required|date_format:H:i',
            'jam_tutup' => 'required|date_format:H:i|after:jam_buka',
            'interval_booking' => 'required|integer|min:15|max:180',
        ], [
            'nama_studio.required' => 'Nama studio wajib diisi.',
            'jam_buka.required' => 'Jam buka wajib diisi.',
            'jam_tutup.required' => 'Jam tutup wajib diisi.',
            'jam_tutup.after' => 'Jam tutup harus setelah jam buka.',
            'interval_booking.min' => 'Interval booking minimal 15 menit.',
            'interval_booking.max' => 'Interval booking maksimal 180 menit.',
        ]);

        $setting = StudioSetting::firstOrCreate(['id' => 1]);

        $setting->update($validated);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan studio berhasil diperbarui.');
    }
}
