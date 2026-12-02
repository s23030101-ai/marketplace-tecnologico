<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'control_number')) {
                $table->string('control_number')->unique()->nullable();
            }
            if (!Schema::hasColumn('users', 'is_verified_student')) {
                $table->boolean('is_verified_student')->default(false);
            }
            if (!Schema::hasColumn('users', 'verification_qr_code')) {
                $table->string('verification_qr_code')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['control_number', 'is_verified_student', 'verification_qr_code']);
        });
    }
};
