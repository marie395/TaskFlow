<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $table = 'commentaires';

    protected $fillable = [
        'contenu',
        'tache_id',
        'employe_id'
    ];

    // Relation avec la tâche
    public function tache()
    {
        return $this->belongsTo(Tache::class);
    }

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }
    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}

