<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employe extends Authenticatable
{
    use Notifiable;

    // ── Table et guard ──────────────────────────────
    protected $table = 'employes';
    protected $guard = 'employe';

    protected $fillable = [
        'name',
        'email',
        'password',
        'telephone',
        'poste',
        'departement',
        'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relations ───────────────────────────────────
    public function taches()
    {
        return $this->hasMany(Tache::class, 'employe_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class, 'employe_id');
    }

    public function notifications()
    {
        return $this->hasMany(AppNotification::class, 'employe_id');
    }

    public function notificationsNonLues()
    {
        return $this->hasMany(AppNotification::class, 'employe_id')->where('is_read', false);
    }
}

