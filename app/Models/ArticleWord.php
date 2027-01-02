<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Backpack\CRUD\app\Models\Traits\CrudTrait;

class ArticleWord extends Model
{
    use HasFactory, CrudTrait;

    protected $fillable = [
        'article_category_id', 'word', 'article', 'translation', 'plural',
        'level', 'example_sentence', 'explanation', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ArticleGameAnswer::class);
    }
}
