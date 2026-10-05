<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountCondition extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'status'];

    public function distributions()
    {
        return $this->hasMany(AccountDistribution::class, 'account_condition_id');
    }
}
