<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'email_signature_name')) {
                $table->string('email_signature_name')->nullable();
            }
            if (!Schema::hasColumn('settings', 'email_signature_position')) {
                $table->string('email_signature_position')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('settings', 'email_signature_name')) {
                $columns[] = 'email_signature_name';
            }
            if (Schema::hasColumn('settings', 'email_signature_position')) {
                $columns[] = 'email_signature_position';
            }
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
