<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public const LIMITE_REMISE_GERANT = 500;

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
        'must_change_password',
        'organization_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'pin_code'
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
            'has_logged_in' => 'boolean',
            'must_change_password' => 'boolean',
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

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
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

    public function isSuperviseur(): bool
    {
        return $this->role === 'superviseur';
    }

    public function isAdminSysteme(): bool
    {
        return $this->role === 'admin_systeme';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin'
            || ($this->role === 'administrateur' && $this->organization_id === null)
            || ($this->relationLoaded('organization') ? $this->organization : $this->organization()->first())?->is_super_admin === true;
    }

    public function isPlatformAdministrator(): bool
    {
        return $this->isSuperAdmin() || $this->isSuperviseur() || $this->isAdminSysteme();
    }

    public function isPlatformSupervisor(): bool
    {
        return in_array($this->role, ['super_admin', 'superviseur', 'admin_systeme'], true)
            || ($this->relationLoaded('organization') ? $this->organization : $this->organization()->first())?->is_super_admin === true;
    }

    public function peutAnnulerFacture(): bool
    {
        return $this->isGerant() || $this->isAdministrateur();
    }

    public function peutFaireRemiseImportante($montant): bool
    {
        if ($this->isAdministrateur()) {
            return true;
        }
        if ($this->isGerant() && $montant <= self::LIMITE_REMISE_GERANT) {
            return true;
        }

        return false;
    }
}
