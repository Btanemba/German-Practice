<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->string('status', 20)->default('new');
            $table->dateTime('interview_at')->nullable();
            $table->string('interview_timezone', 64)->nullable();
            $table->text('interview_details')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropColumn(['status', 'interview_at', 'interview_timezone', 'interview_details']);
        });
    }
};
