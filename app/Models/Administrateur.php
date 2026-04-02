<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Administrateur extends Authenticatable
{
    use Notifiable;

    // ── Table et guard ──────────────────────────────
    protected $table = 'administrateurs';
    protected $guard = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'telephone',
        'poste',
        'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relations ───────────────────────────────────
    public function projets()
    {
        return $this->hasMany(Projet::class, 'administrateur_id');
    }

    public function taches()
    {
        return $this->hasMany(Tache::class, 'administrateur_id');
    }

    public function notificationsEnvoyees()
    {
        return $this->hasMany(AppNotification::class, 'administrateur_id');
    }
}
