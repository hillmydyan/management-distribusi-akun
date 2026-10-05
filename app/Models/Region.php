<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'status'];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }
}
