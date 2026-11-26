<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Partner extends Authenticatable
{
    protected $fillable = ['name', 'phone', 'username', 'password', 'notes'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    public function projects()
    {
        return $this->hasMany(PartnerProject::class);
    }
}
