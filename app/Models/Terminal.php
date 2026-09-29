<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Terminal extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'is_active', 'adresse_ip'];

    public function caisseSessions()
    {
        return $this->hasMany(CaisseSession::class);
    }
}
