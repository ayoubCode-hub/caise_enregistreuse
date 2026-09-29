<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MouvementCaisse extends Model
{
    use HasFactory;

    protected $fillable = ['caisse_session_id', 'user_id', 'type_mouvement', 'montant', 'motif'];

    public function caisseSession()
    {
        return $this->belongsTo(CaisseSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
