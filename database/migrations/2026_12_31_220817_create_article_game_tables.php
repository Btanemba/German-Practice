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
        if (!Schema::hasTable('article_categories')) {
            Schema::create('article_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('article_words')) {
            Schema::create('article_words', function (Blueprint $table) {
                $table->id();
                $table->foreignId('article_category_id')->constrained()->cascadeOnDelete();
                $table->string('word');
                $table->enum('article', ['der', 'die', 'das']);
                $table->string('translation');
                $table->string('plural')->nullable();
                $table->enum('level', ['A1', 'A2', 'B1', 'B2', 'C1', 'C2']);
                $table->text('example_sentence')->nullable();
                $table->text('explanation')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['article_category_id', 'word', 'article']);
                $table->index(['level', 'is_active']);
            });
        }

        if (!Schema::hasTable('article_game_sessions')) {
            Schema::create('article_game_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_category_id')->nullable()->constrained()->nullOnDelete();
                $table->enum('level', ['A1', 'A2', 'B1', 'B2', 'C1', 'C2']);
                $table->unsignedTinyInteger('total_questions');
                $table->unsignedTinyInteger('correct_answers')->default(0);
                $table->unsignedTinyInteger('wrong_answers')->default(0);
                $table->unsignedInteger('score')->default(0);
                $table->unsignedInteger('xp_earned')->default(0);
                $table->unsignedTinyInteger('best_streak')->default(0);
                $table->enum('status', ['in_progress', 'completed', 'abandoned'])->default('in_progress');
                $table->enum('mode', ['normal', 'revision'])->default('normal');
                $table->timestamp('started_at');
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'status', 'completed_at']);
                $table->index(['level', 'status', 'score']);
            });
        }

        if (!Schema::hasTable('article_game_answers')) {
            Schema::create('article_game_answers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('article_game_session_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_word_id')->constrained()->restrictOnDelete();
                $table->unsignedTinyInteger('question_order');
                $table->enum('selected_article', ['der', 'die', 'das'])->nullable();
                $table->enum('correct_article', ['der', 'die', 'das']);
                $table->boolean('is_correct')->nullable();
                $table->unsignedTinyInteger('points_earned')->default(0);
                $table->timestamp('answered_at')->nullable();
                $table->timestamps();

                $table->unique(['article_game_session_id', 'article_word_id'], 'answers_session_word_unique');
                $table->unique(['article_game_session_id', 'question_order'], 'answers_session_order_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_game_answers');
        Schema::dropIfExists('article_game_sessions');
        Schema::dropIfExists('article_words');
        Schema::dropIfExists('article_categories');
    }
};
