<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->after('full_name');
            $table->timestamp('email_verified_at')
                ->nullable()
                ->after('email');
            $table->string('password')->nullable()->after('email_verified_at');
            $table->rememberToken();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'email_verified_at',
                'password',
                'remember_token',
            ]);
        });
    }
};