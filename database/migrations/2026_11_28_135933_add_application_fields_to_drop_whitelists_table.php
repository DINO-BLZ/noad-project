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
        Schema::table('drop_whitelists', function (Blueprint $table) {
            $table->string('full_name')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('full_name');
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('wilaya')->nullable()->after('phone');
            $table->string('preferred_size', 10)->nullable()->after('wilaya');
            $table->text('motivation')->nullable()->after('preferred_size');
            $table->boolean('terms_accepted')->default(false)->after('motivation');
            $table->string('access_key', 64)->nullable()->unique()->after('status');
            $table->string('access_window')->nullable()->after('access_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drop_whitelists', function (Blueprint $table) {
            $table->dropUnique(['access_key']);
            $table->dropColumn([
                'full_name',
                'email',
                'phone',
                'wilaya',
                'preferred_size',
                'motivation',
                'terms_accepted',
                'access_key',
                'access_window',
            ]);
        });
    }
};
