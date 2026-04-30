<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parkir_id')->constrained('transactions');
            $table->enum('metode', ['tunai', 'digital'])->default('tunai');
            $table->integer('jumlah');
            $table->timestamp('waktu_bayar')->useCurrent();
            $table->enum('status', ['pending', 'sukses', 'batal'])->default('sukses');
            $table->foreignId('satpam_id')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};