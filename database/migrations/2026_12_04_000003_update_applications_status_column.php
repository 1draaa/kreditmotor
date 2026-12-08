<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'verifikasi_admin',
                'survey',
                'approved',
                'perlu_unggah_ulang',
                'rejected',
                'completed',
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'survey',
                'approved',
                'rejected',
                'completed',
            ])->default('pending')->change();
        });
    }
};
