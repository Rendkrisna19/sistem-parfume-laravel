<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Menambahkan kolom alamat tepat di bawah user_id agar rapi
            $table->string('name')->after('user_id');
            $table->string('phone')->after('name');
            $table->string('province')->after('phone');
            $table->string('city')->after('province');
            $table->text('address')->after('city');
            $table->string('postal_code')->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Rollback jika terjadi kesalahan
            $table->dropColumn(['name', 'phone', 'province', 'city', 'address', 'postal_code']);
        });
    }
};