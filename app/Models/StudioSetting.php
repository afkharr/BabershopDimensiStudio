<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudioSetting extends Model
{
    protected $table = 'studio_settings';

    protected $fillable = [
        'nama_studio',
        'deskripsi',
        'no_whatsapp',
        'alamat',
        'jam_buka',
        'jam_tutup',
        'interval_booking',
    ];
}
