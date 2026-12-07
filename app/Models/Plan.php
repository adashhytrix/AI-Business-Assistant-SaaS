<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = ['code', 'name', 'monthly_price', 'max_leads', 'features'];

    protected function casts(): array
    {
        return ['monthly_price' => 'decimal:2', 'max_leads' => 'integer', 'features' => 'array'];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
