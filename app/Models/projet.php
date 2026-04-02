<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
        'deadline',
        'administrateur_id'
    ];

    // Relations
    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class);
    }

    public function taches()
    {
        return $this->hasMany(Tache::class);
    }

    // Couleur du statut
    public function statusColor()
    {
        return match ($this->status) {
            'a_faire' => 'blue',
            'en_cours' => 'yellow',
            'en_revision' => 'orange',
            'termine' => 'green',
            default => 'gray'
        };
    }

    // Label du statut
    public function statusLabel()
    {
        return match ($this->status) {
            'a_faire' => 'À faire',
            'en_cours' => 'En cours',
            'en_revision' => 'En révision',
            'termine' => 'Terminée',
            default => 'Inconnu'
        };
    }

    // Pourcentage d'avancement du projet
    public function progressPercentage()
    {
        $totalTaches = $this->taches()->count();
        if ($totalTaches === 0) {
            return 0;
        }

        $tachesTerminees = $this->taches()->where('status', 'termine')->count();

        return round(($tachesTerminees / $totalTaches) * 100);
    }
}
