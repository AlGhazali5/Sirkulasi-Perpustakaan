<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_code')->unique(); // kode peminjaman
            $table->foreignId('member_id')->constrained()->onDelete('restrict');
            $table->foreignId('book_copy_id')->constrained()->onDelete('restrict');
            $table->foreignId('user_id')->constrained()->onDelete('restrict'); // admin yang input
            $table->date('loan_date');
            $table->date('due_date'); // tanggal jatuh tempo
            $table->date('return_date')->nullable(); // tanggal dikembalikan
            $table->integer('extension_count')->default(0); // berapa kali diperpanjang
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
