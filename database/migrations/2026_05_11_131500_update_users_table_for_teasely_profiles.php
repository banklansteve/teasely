<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'uid')) {
                $table->char('uid', 26)->nullable()->after('id')->unique();
            }
            if (! Schema::hasColumn('users', 'slug')) {
                $table->string('slug')->nullable()->after('uid')->unique();
            }
            if (! Schema::hasColumn('users', 'role_id')) {
                $table->unsignedTinyInteger('role_id')->default(2)->index()->after('slug');
            }
            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status', 40)->default('active')->index()->after('role_id');
            }
            if (! Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name', 80)->nullable()->after('status');
            }
            if (! Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name', 80)->nullable()->after('first_name');
            }
            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username', 50)->nullable()->unique()->after('last_name');
            }
            if (! Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->index()->after('email');
            }
            if (! Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 30)->nullable()->after('date_of_birth');
            }
            if (! Schema::hasColumn('users', 'postcode')) {
                $table->string('postcode', 20)->nullable()->index()->after('gender');
            }
            if (! Schema::hasColumn('users', 'country_code')) {
                $table->string('country_code', 2)->nullable()->index()->after('postcode');
            }
            if (! Schema::hasColumn('users', 'city')) {
                $table->string('city', 120)->nullable()->index()->after('country_code');
            }
            if (! Schema::hasColumn('users', 'intention')) {
                $table->string('intention', 80)->nullable()->index()->after('city');
            }
            if (! Schema::hasColumn('users', 'hobbies')) {
                $table->json('hobbies')->nullable()->after('intention');
            }
            if (! Schema::hasColumn('users', 'interests')) {
                $table->json('interests')->nullable()->after('hobbies');
            }
            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('interests');
            }
            if (! Schema::hasColumn('users', 'profile_photo_url')) {
                $table->string('profile_photo_url')->nullable()->after('bio');
            }
            if (! Schema::hasColumn('users', 'is_profile_completed')) {
                $table->boolean('is_profile_completed')->default(false)->index()->after('profile_photo_url');
            }
            if (! Schema::hasColumn('users', 'is_hidden')) {
                $table->boolean('is_hidden')->default(false)->index()->after('is_profile_completed');
            }
            if (! Schema::hasColumn('users', 'last_active_at')) {
                $table->timestamp('last_active_at')->nullable()->index()->after('is_hidden');
            }
            if (! Schema::hasColumn('users', 'onboarded_at')) {
                $table->timestamp('onboarded_at')->nullable()->after('last_active_at');
            }
            if (! Schema::hasColumn('users', 'onboarding_step')) {
                $table->unsignedTinyInteger('onboarding_step')->default(1)->after('onboarded_at');
            }
            if (! Schema::hasColumn('users', 'onboarding_answers')) {
                $table->json('onboarding_answers')->nullable()->after('onboarding_step');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'uid',
                'slug',
                'role_id',
                'status',
                'first_name',
                'last_name',
                'username',
                'date_of_birth',
                'gender',
                'postcode',
                'country_code',
                'city',
                'intention',
                'hobbies',
                'interests',
                'bio',
                'profile_photo_url',
                'is_profile_completed',
                'is_hidden',
                'last_active_at',
                'onboarded_at',
                'onboarding_step',
                'onboarding_answers',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
