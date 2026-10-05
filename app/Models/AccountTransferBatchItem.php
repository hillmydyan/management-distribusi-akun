<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountTransferBatchItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function batch()
    {
        return $this->belongsTo(AccountTransferBatch::class, 'batch_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
