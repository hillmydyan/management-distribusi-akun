<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_id',
        'holder_id',
        'username_new',
        'distributed_at',
        'taken_at',
        'returned_at',
        'status',
        'account_condition_id',
        'notes',
    ];

    protected $casts = [
        'distributed_at' => 'datetime',
        'taken_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function holder()
    {
        return $this->belongsTo(MarketingHolder::class, 'holder_id');
    }

    public function condition()
    {
        return $this->belongsTo(AccountCondition::class, 'account_condition_id');
    }
}
