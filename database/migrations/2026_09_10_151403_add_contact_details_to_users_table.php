<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->text('address')
                ->nullable()
                ->after('email');

            $table->string('phone', 30)
                ->nullable()
                ->after('address');

            $table->string('whatsapp', 30)
                ->nullable()
                ->after('phone');

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'address',
                'phone',
                'whatsapp',
            ]);

        });
    }
};

