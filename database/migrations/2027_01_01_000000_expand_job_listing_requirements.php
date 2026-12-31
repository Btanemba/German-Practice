<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->text('requirements')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('job_listings')->whereRaw('length(requirements) > ?', [255])->exists()) {
            throw new \RuntimeException('Cannot shorten job requirements while entries exceed 255 bytes.');
        }

        Schema::table('job_listings', function (Blueprint $table) {
            $table->string('requirements')->nullable()->change();
        });
    }
};
