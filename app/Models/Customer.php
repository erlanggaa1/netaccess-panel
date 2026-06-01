<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'address', 'company_name',
        'customer_type', 'status', 'notes',
    ];

    public function vpnUsers(): HasMany
    {
        return $this->hasMany(VpnUser::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function activeVpnUsers(): HasMany
    {
        return $this->vpnUsers()->where('status', 'active');
    }
}
