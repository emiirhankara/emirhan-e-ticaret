<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('products')->insert([
            'name' => 'Bez Çanta',
            'description' => 'Sürdürülebilir ve çevre dostu %100 pamuklu kumaştan imal edilmiş, günlük kullanım için ideal dayanıklı bez çanta.',
            'width' => 23,
            'height' => 23,
            'price' => 49.90,
            'image_path' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('products')->where('name', 'Bez Çanta')->delete();
    }
};
