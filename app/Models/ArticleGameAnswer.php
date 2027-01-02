<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleGameAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_game_session_id', 'article_word_id', 'question_order',
        'selected_article', 'correct_article', 'is_correct',
        'points_earned', 'answered_at',
    ];

    protected function casts(): array
    {
        return ['is_correct' => 'boolean', 'answered_at' => 'datetime'];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ArticleGameSession::class, 'article_game_session_id');
    }

    public function word(): BelongsTo
    {
        return $this->belongsTo(ArticleWord::class, 'article_word_id');
    }
}
