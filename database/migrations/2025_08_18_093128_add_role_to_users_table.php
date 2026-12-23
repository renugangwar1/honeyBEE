<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // The create_users_table migration already adds the role column on new installs.
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password'); // 'admin' or 'user'
            }
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role','is_active']);
        });
    }
};
