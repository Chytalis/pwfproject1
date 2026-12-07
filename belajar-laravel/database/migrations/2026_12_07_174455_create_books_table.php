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
        Schema::create('books', function (Blueprint $table) {
        $table->id();                              // ID
        $table->string('title');                   // judul
        $table->string('author');                  // penulis
        $table->unsignedSmallInteger('year');      // tahun terbit
        $table->unsignedInteger('stock')->default(0); // stok
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }


};
