<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('flights', function (Blueprint $table) {
        $table->id();
        $table->string('airline'); // Nama maskapai
        $table->string('origin'); // Kota asal
        $table->string('destination'); // Kota tujuan
        $table->dateTime('departure_time'); // Waktu berangkat
        $table->dateTime('arrival_time'); // Waktu tiba
        $table->decimal('price', 10, 2); // Harga tiket
        $table->timestamps();
    });
}




    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
