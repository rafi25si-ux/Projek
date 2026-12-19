<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_tambahans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga');
            $table->enum('satuan', ['Per Sesi', 'Per Jam'])->default('Per Sesi');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('reservasi_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasis')->onDelete('cascade');
            $table->foreignId('layanan_tambahan_id')->constrained('layanan_tambahans')->onDelete('cascade');
            $table->string('nama_layanan');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        Schema::table('reservasis', function (Blueprint $table) {
            if (!Schema::hasColumn('reservasis', 'biaya_tambahan')) {
                $table->integer('biaya_tambahan')->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('reservasis', 'reschedule_count')) {
                $table->unsignedTinyInteger('reschedule_count')->default(0)->after('catatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn(['biaya_tambahan', 'reschedule_count']);
        });
        Schema::dropIfExists('reservasi_layanan');
        Schema::dropIfExists('layanan_tambahans');
    }
};
