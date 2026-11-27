<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('user', 'nama_lengkap')) {
            Schema::table('user', function (Blueprint $table) {
                $table->string('nama_lengkap')->nullable()->after('username');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('user', 'nama_lengkap')) {
            Schema::table('user', function (Blueprint $table) {
                $table->dropColumn('nama_lengkap');
            });
        }
    }
};
