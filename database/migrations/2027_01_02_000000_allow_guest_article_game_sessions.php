<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_game_sessions', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('guest_first_name', 100)->nullable()->after('user_id');
            $table->string('guest_last_name', 100)->nullable()->after('guest_first_name');
            $table->string('guest_email')->nullable()->after('guest_last_name');
        });
    }

    public function down(): void
    {
        $guestSessions = DB::table('article_game_sessions')->whereNull('user_id');
        DB::table('article_game_answers')
            ->whereIn('article_game_session_id', (clone $guestSessions)->select('id'))
            ->delete();
        $guestSessions->delete();

        Schema::table('article_game_sessions', function (Blueprint $table) {
            $table->dropColumn(['guest_first_name', 'guest_last_name', 'guest_email']);
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
