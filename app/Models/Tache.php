<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    protected $table = 'taches';

    protected $fillable = [
        'titre',
        'description',
        'status',
        'priorite',
        'deadline',
        'projet_id',
        'employe_id',
        'administrateur_id',
    ];

    // ── Relations ───────────────────────────────────
    public function projet()
    {
        return $this->belongsTo(Projet::class, 'projet_id');
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class, 'administrateur_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class, 'tache_id');
    }

    public function notifications()
    {
        return $this->hasMany(AppNotification::class, 'tache_id');
    }

    // ── Méthodes utilitaires ────────────────────────
    public function statusLabel(): string
    {
        return match($this->status) {
            'a_faire'     => 'À faire',
            'en_cours'    => 'En cours',
            'en_revision' => 'En révision',
            'termine'     => 'Terminé',
            default       => $this->status,
        };
    }

    public function prioriteLabel(): string
    {
        return match($this->priorite) {
            'basse'   => 'Basse',
            'normale' => 'Normale',
            'haute'   => 'Haute',
            'urgente' => 'Urgente',
            default   => $this->priorite,
        };
    }

    public function prioriteCouleur(): string
    {
        return match($this->priorite) {
            'basse'   => '#8892A4',
            'normale' => '#00D4FF',
            'haute'   => '#FFA500',
            'urgente' => '#FF4D4D',
            default   => '#8892A4',
        };
    }

    public function statusCouleur(): string
    {
        return match($this->status) {
            'a_faire'     => '#8892A4',
            'en_cours'    => '#00D4FF',
            'en_revision' => '#FFA500',
            'termine'     => '#C8FF00',
            default       => '#8892A4',
        };
    }
}
