<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'show_online_status')) {
                $table
                    ->boolean('show_online_status')
                    ->default(false)
                    ->index()
                    ->after('is_hidden');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'show_online_status')) {
                $table->dropColumn('show_online_status');
            }
        });
    }
};

