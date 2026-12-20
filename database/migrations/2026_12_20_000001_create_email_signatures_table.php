<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateEmailSignaturesTable extends Migration
{
    public function up()
    {
        Schema::create('email_signatures', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('smtp_username')->nullable();
            $table->text('smtp_password')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        foreach (config('email-signatures.profiles', []) as $email => $profile) {
            DB::table('email_signatures')->insert([
                'email' => $email,
                'name' => $profile['name'],
                'position' => $profile['position'] ?? null,
                'smtp_username' => $profile['smtp_username'] ?? $email,
                'smtp_password' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('email_signatures');
    }
}
