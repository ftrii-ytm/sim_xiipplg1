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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('id_reservasi');
            $table->string('id_kamar');
            $table->string('nama_tamu');
            $table->integer('no_hp');
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('jumlah_tamu');
            $table->integer('total_bayar');
            $table->enum('status_reservasi', ['booking', 'check in', 'selesai', 'batal',])->default('booking');
            $table->timestamps();

            $table->foreign('id_kamar')->references('id_kamar')->on('datakamar')->cascadeOnDelete();
            });

                }

                /**
                 * Reverse the migrations.
                 */
                public function down(): void
                {
                    Schema::dropIfExists('reservasi');
                }
            };
