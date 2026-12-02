<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('npm')->unique();
            $table->string('name');
            $table->text('address');
            $table->string('phone', 20);
            $table->string('postal_code', 10);
            $table->enum('prodi', [
                'S1 Akuntansi',
                'S1 Manajemen',
                'S1 Biokewirausahaan',
                'S1 Sistem Informasi',
                'S1 Teknologi Informasi',
                'S1 Pariwisata',
                'D4 Bisnis Digital',
                'S2 Magister Manajemen',
                'S2 Magister Akuntansi',
            ]);
            $table->date('registered_at');           // tanggal daftar anggota
            $table->date('expires_at');               // tanggal berakhir keanggotaan (auto dari prodi)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
