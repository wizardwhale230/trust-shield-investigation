<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('fraud_cases', 'assigned_admin_id')) {
            Schema::table('fraud_cases', function (Blueprint $table) {
                $table->foreignId('assigned_admin_id')->nullable()->after('team_member_id')
                    ->constrained('admins')->nullOnDelete();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('fraud_cases', 'assigned_admin_id')) {
            Schema::table('fraud_cases', function (Blueprint $table) {
                $table->dropConstrainedForeignId('assigned_admin_id');
            });
        }
    }
};
