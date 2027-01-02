<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Backpack\CRUD\app\Models\Traits\CrudTrait;

class ArticleCategory extends Model
{
    use HasFactory, CrudTrait;

    protected $fillable = ['name', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function words(): HasMany
    {
        return $this->hasMany(ArticleWord::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ArticleGameSession::class);
    }
}
