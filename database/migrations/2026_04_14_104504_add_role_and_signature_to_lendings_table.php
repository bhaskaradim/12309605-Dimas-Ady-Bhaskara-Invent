<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lendings', function (Blueprint $table) {
            $table->string('role_peminjam')->nullable()->after('name');
            $table->text('signature')->nullable()->after('ket');
        });
    }

    public function down(): void
    {
        Schema::table('lendings', function (Blueprint $table) {
            $table->dropColumn(['role_peminjam', 'signature']);
        });
    }
};
