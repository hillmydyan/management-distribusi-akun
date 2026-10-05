<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountTransferBatch extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    
    protected $casts = [
        'batch_date' => 'date',
        'sent_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(AccountTransferBatchItem::class, 'batch_id');
    }

    public function category()
    {
        return $this->belongsTo(AccountCategory::class, 'category_id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }
}
