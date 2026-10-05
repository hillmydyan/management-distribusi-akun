<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = ['device_identifier', 'phone_number', 'region_id', 'status', 'notes'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }
}
