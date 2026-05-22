<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            if (! Schema::hasColumn('patients', 'google_sub')) {
                $table->string('google_sub')->nullable()->unique()->after('user_id');
            }
            if (! Schema::hasColumn('patients', 'google_email')) {
                $table->string('google_email')->nullable()->unique()->after('google_sub');
            }
            if (! Schema::hasColumn('patients', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('google_email');
            }
            if (! Schema::hasColumn('patients', 'remember_token')) {
                $table->rememberToken()->after('email_verified_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table): void {
            if (Schema::hasColumn('patients', 'remember_token')) {
                $table->dropColumn('remember_token');
            }
            if (Schema::hasColumn('patients', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
            if (Schema::hasColumn('patients', 'google_email')) {
                $table->dropUnique(['google_email']);
                $table->dropColumn('google_email');
            }
            if (Schema::hasColumn('patients', 'google_sub')) {
                $table->dropUnique(['google_sub']);
                $table->dropColumn('google_sub');
            }
        });
    }
};

