<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('pending')->after('payment_status');
            }
            if (!Schema::hasColumn('orders', 'il')) {
                $table->string('il')->nullable();
            }
            if (!Schema::hasColumn('orders', 'ilce')) {
                $table->string('ilce')->nullable();
            }
            if (!Schema::hasColumn('orders', 'adres')) {
                $table->text('adres')->nullable();
            }
            if (!Schema::hasColumn('orders', 'kapi_no')) {
                $table->string('kapi_no')->nullable();
            }
            if (!Schema::hasColumn('orders', 'telefon')) {
                $table->string('telefon')->nullable();
            }
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('payment_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = ['status', 'il', 'ilce', 'adres', 'kapi_no', 'telefon', 'payment_method'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
