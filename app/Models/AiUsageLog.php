<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiUsageLog extends Model
{
    protected $fillable = [
        'business_id', 'user_id', 'lead_id', 'action', 'model',
        'input_tokens', 'output_tokens', 'cost_usd', 'metadata',
    ];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'cost_usd' => 'decimal:6'];
    }
}
