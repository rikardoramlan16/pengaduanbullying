<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengaduan', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_bullying')->nullOnDelete();
            $table->foreignId('assigned_guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_urgent')->default(false);
            $table->date('tanggal_kejadian');
            $table->string('lokasi');
            $table->longText('kronologi');
            $table->text('pihak_terlibat')->nullable();
            $table->enum('status', [
                'menunggu',
                'ditinjau',
                'diproses',
                'perlu_tindak_lanjut',
                'selesai',
            ])->default('menunggu');
            $table->timestamp('ditinjau_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('is_urgent');
        });

        Schema::create('bukti_pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduan')->cascadeOnDelete();
            $table->string('path');
            $table->string('nama_file');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('ukuran')->default(0);
            $table->timestamps();
        });

        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduan')->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', [
                'menunggu',
                'ditinjau',
                'diproses',
                'perlu_tindak_lanjut',
                'selesai',
            ]);
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('penanganan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduan')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->string('tindakan');
            $table->text('catatan');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penanganan');
        Schema::dropIfExists('riwayat_status');
        Schema::dropIfExists('bukti_pengaduan');
        Schema::dropIfExists('pengaduan');
    }
};
