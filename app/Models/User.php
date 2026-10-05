<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    public function accounts()
    {
        return $this->hasMany(Account::class, 'created_by');
    }

    public function operationalProcesses()
    {
        return $this->hasMany(OperationalProcess::class, 'pic_user_id');
    }

    public function yellowCartProcesses()
    {
        return $this->hasMany(YellowCartProcess::class, 'processed_by');
    }

    public function verifications()
    {
        return $this->hasMany(AccountVerification::class, 'verified_by');
    }

    public function accountHistories()
    {
        return $this->hasMany(AccountHistory::class, 'user_id');
    }
}
