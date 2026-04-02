<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'titre',
        'message',
        'type',
        'administrateur_id',
        'employe_id',
        'tache_id',
        'is_read',
    ];

    // ── Relations ───────────────────────────────────
    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class, 'administrateur_id');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    public function tache()
    {
        return $this->belongsTo(Tache::class, 'tache_id');
    }

    // ── Méthodes utilitaires ────────────────────────
    public function typeCouleur(): string
    {
        return match($this->type) {
            'info'   => '#00D4FF',
            'tache'  => '#C8FF00',
            'alerte' => '#FF4D4D',
            'succes' => '#4ADE80',
            default  => '#8892A4',
        };
    }

    public function typeIcon(): string
    {
        return match($this->type) {
            'info'   => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'tache'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2',
            'alerte' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
            'succes' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            default  => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5',
        };
    }
}
