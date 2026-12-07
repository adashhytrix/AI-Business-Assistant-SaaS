<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailySalesReport extends Model
{
    protected $fillable = ['business_id', 'report_date', 'metrics', 'summary', 'model', 'generated_at'];

    protected function casts(): array
    {
        return ['report_date' => 'date', 'metrics' => 'array', 'generated_at' => 'datetime'];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
