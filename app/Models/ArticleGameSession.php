<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Backpack\CRUD\app\Models\Traits\CrudTrait;

class ArticleGameSession extends Model
{
    use HasFactory, CrudTrait;

    protected $fillable = [
        'user_id', 'guest_first_name', 'guest_last_name', 'guest_email', 'article_category_id', 'level', 'total_questions',
        'correct_answers', 'wrong_answers', 'score', 'xp_earned', 'best_streak',
        'status', 'mode', 'started_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ArticleGameAnswer::class)->orderBy('question_order');
    }
}
