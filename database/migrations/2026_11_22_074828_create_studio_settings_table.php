
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_settings', function (Blueprint $table) {
            $table->id();

            // Informasi Studio
            $table->string('nama_studio')->default('Demensi Studio');
            $table->text('deskripsi')->nullable();
            $table->string('no_whatsapp', 20)->nullable();
            $table->text('alamat')->nullable();

            // Pengaturan Operasional
            $table->time('jam_buka')->default('10:00:00');
            $table->time('jam_tutup')->default('22:00:00');
            $table->unsignedSmallInteger('interval_booking')->default(60);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_settings');
    }
};
