<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add role and status columns; role limited to known values in app logic
            if (!Schema::hasColumn('users', 'role')) {
                // default to 'customer' for new users
                $table->string('role')->default('customer')->after('email');
            }
            if (!Schema::hasColumn('users', 'status')) {
                // status stored as tiny integer (1 = active, 0 = inactive)
                $table->tinyInteger('status')->default(1)->after('role');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
