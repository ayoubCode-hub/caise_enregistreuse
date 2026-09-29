<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'pin_code',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function caisseSessions()
    {
        return $this->hasMany(CaisseSession::class);
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementCaisse::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function isCaissier(): bool
    {
        return $this->role === 'caissier';
    }

    public function isGerant(): bool
    {
        return $this->role === 'gerant';
    }

    public function isAdministrateur(): bool
    {
        return $this->role === 'administrateur';
    }

    public function peutAnnulerFacture(): bool
    {
        return $this->isGerant() || $this->isAdministrateur();
    }

    public function peutFaireRemiseImportante($montant): bool
    {
        if ($this->isAdministrateur()) return true;
        if ($this->isGerant() && $montant <= 50) return true;
        return false;
    }
}
