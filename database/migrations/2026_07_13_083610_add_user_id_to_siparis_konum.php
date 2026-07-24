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
        Schema::table('siparis_konum', function (Blueprint $table) {
        // Eğer sütun zaten yoksa ekle (hata almamak için güvenli yöntem)
        if (!Schema::hasColumn('siparis_konum', 'user_id')) {
            $table->unsignedBigInteger('user_id')->after('id');
        }
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siparis_konum', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};
