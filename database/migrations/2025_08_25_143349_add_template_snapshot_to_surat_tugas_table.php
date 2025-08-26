<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_tugas', function (Blueprint $table) {
            // Kolom untuk menyimpan snapshot data dari template
            $table->string('template_nama_kementerian')->nullable()->after('pagu_desentralisasi');
            $table->string('template_nama_direktur')->nullable()->after('template_nama_kementerian');
            $table->string('template_nip_direktur')->nullable()->after('template_nama_direktur');
            $table->json('template_tembusan')->nullable()->after('template_nip_direktur');
        });
    }

    public function down(): void
    {
        Schema::table('surat_tugas', function (Blueprint $table) {
            $table->dropColumn([
                'template_nama_kementerian',
                'template_nama_direktur',
                'template_nip_direktur',
                'template_tembusan',
            ]);
        });
    }
};
