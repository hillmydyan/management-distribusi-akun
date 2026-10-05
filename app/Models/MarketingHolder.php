<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingHolder extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'username', 'phone', 'department', 'status'];

    public function distributions()
    {
        return $this->hasMany(AccountDistribution::class, 'holder_id');
    }
}
