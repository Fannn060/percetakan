<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('detail_pesanans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pesanan_id')->constrained()->onDelete('cascade');
        $table->foreignId('layanan_id')->constrained()->onDelete('cascade');
        $table->string('ukuran')->nullable(); // misal: 1x1m, A4
        $table->integer('jumlah');
        $table->string('file_upload')->nullable();
        $table->text('catatan')->nullable();
        $table->decimal('harga_satuan', 12, 2);
        $table->decimal('subtotal', 12, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanans');
    }
};
