
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            // Membuat index biasa untuk barber_id.
            // Index ini tetap mendukung foreign key.
            $table->index(
                'barber_id',
                'bookings_barber_id_index'
            );

            // Menghapus unique jadwal barber.
            $table->dropUnique(
                'bookings_barber_id_tanggal_jam_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            // Mengembalikan unique jadwal barber.
            $table->unique([
                'barber_id',
                'tanggal',
                'jam',
            ]);

            // Menghapus index biasa jika migration di-rollback.
            $table->dropIndex(
                'bookings_barber_id_index'
            );
        });
    }
};
