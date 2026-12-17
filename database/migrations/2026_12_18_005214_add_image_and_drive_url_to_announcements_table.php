<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('image')->nullable()->after('content');
            $table->string('drive_url', 2048)->nullable()->after('image');
            $table->string('document_label', 120)->nullable()->after('drive_url');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn(['image', 'drive_url', 'document_label']);
        });
    }
};