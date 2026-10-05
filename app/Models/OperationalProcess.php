<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperationalProcess extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_id',
        'pic_user_id',
        'category_id',
        'period',
        'sent_at',
        'received_at',
        'started_at',
        'completed_at',
        'returned_at',
        'follower',
        'status',
        'notes',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'received_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }

    public function category()
    {
        return $this->belongsTo(AccountCategory::class, 'category_id');
    }
}
