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
        Schema::create('table_artikel', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();

            // BARU: Kolom untuk ringkasan artikel
            // Sesuai dengan name="excerpt"
            $table->text('ringkasan');

            $table->longText('content');

            // MODIFIKASI: Sesuai name="thumbnail" dan di form 'required'
            // ->nullable() dihilangkan
            $table->string('sampul');

            $table->foreignId('penulis_id')->constrained('table_penulis')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('kategori_id')->constrained('table_kategori')
                ->onUpdate('cascade')->onDelete('cascade');

            // BARU: Kolom untuk status (draft, published, scheduled)
            // Sesuai dengan name="status"
            $table->string('status')->default('draft');

            // BARU: Kolom untuk tags (disimpan sebagai string dipisah koma)
            // Sesuai dengan name="tags". Dibuat nullable karena opsional.
            $table->string('tags')->nullable();

            // Kolom ini tetap dipertahankan untuk diisi oleh Controller
            // saat status = 'published' atau 'scheduled'
            $table->timestamp('tanggal_diposting')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_artikel');
    }
};
