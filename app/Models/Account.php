<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_number',
        'tiktok_username',
        'google_email',
        'google_password',
        'device_id',
        'region_id',
        'account_status',
        'is_advertised',
        'is_re_raised',
        'account_source',
        'created_by',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function operationalProcesses()
    {
        return $this->hasMany(OperationalProcess::class);
    }

    public function yellowCartProcesses()
    {
        return $this->hasMany(YellowCartProcess::class);
    }

    public function verifications()
    {
        return $this->hasMany(AccountVerification::class);
    }

    public function distributions()
    {
        return $this->hasMany(AccountDistribution::class);
    }

    public function histories()
    {
        return $this->hasMany(AccountHistory::class);
    }

    public function stockChecks()
    {
        return $this->hasMany(StockCheck::class);
    }
}
