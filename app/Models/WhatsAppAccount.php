<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppAccount extends Model
{
    protected $table = 'whatsapp_accounts';

    protected $fillable = ['business_id', 'phone_number_id', 'business_account_id', 'access_token', 'verify_token', 'status'];

    protected function casts(): array
    {
        return ['access_token' => 'encrypted', 'verify_token' => 'encrypted'];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
