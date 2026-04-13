// database/migrations/2026_02_10_012146_create_datakamar_table.php

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datakamar', function (Blueprint $table) {
            $table->string('id_kamar', 10)->primary(); // Manual input
            $table->string('no_kamar', 5)->unique();
            $table->enum('tipe_kamar', ['Standard', 'Deluxe', 'Suite']); // PASTIKAN INI
            $table->decimal('harga_kamar', 12, 2);
            $table->enum('status_kamar', ['tersedia', 'tidak tersedia'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datakamar');
    }
};