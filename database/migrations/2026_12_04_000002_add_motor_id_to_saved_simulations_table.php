<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('saved_simulations', function (Blueprint $table) {
            $table->foreignId('motor_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('saved_simulations', function (Blueprint $table) {
            $table->dropForeign(['motor_id']);
            $table->dropColumn('motor_id');
        });
    }
};
