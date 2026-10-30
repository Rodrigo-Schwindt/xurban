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
        Schema::table('nosotros', function (Blueprint $table) {
            $table->string('image_banner')->nullable()->after('image_home');
        });
    }

    public function down(): void
    {
        Schema::table('nosotros', function (Blueprint $table) {
            $table->dropColumn('image_banner');
        });
    }
};
