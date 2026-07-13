<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed default settings
        DB::table('settings')->insert([
            ['key' => 'contact_email_1', 'value' => 'info@holtiq.com', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_email_2', 'value' => 'support@holtiq.com', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_phone', 'value' => '+90 555 555 55 55', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_address', 'value' => 'HoltIQ Office, İstanbul, Türkiye', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_map_iframe', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d192639.11718012648!2d28.847559196924823!3d41.005500511874944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14caa7040068086b%3A0xe1cc1e9777b17723!2zSXPZdGFuYnVs!5e0!3m2!1str!2str!4v1700000000000!5m2!1str!2str', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
