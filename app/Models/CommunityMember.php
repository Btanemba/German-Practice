<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityMember extends Model
{
    use CrudTrait;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'postal_code',
        'address',
        'house_number',
        'city',
        'country',
        'gender',
        'date_of_birth',
        'subscription_model',
        'subscription_begins',
        'subscription_ends',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'subscription_begins' => 'date',
        'subscription_ends' => 'date',
    ];

    public function getSubscriptionStatusAttribute(): string
    {
        if (! $this->subscription_begins || ! $this->subscription_ends) {
            return 'incomplete';
        }

        $today = today();
        if ($this->subscription_ends->lt($today)) {
            return 'expired';
        }

        return $this->subscription_begins->gt($today) ? 'upcoming' : 'active';
    }
}
