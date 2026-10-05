<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YellowCartProcess extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_id',
        'processed_by',
        'status',
        'failure_category_id',
        'notes',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function failureCategory()
    {
        return $this->belongsTo(YellowCartFailureCategory::class, 'failure_category_id');
    }
}
