<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tache;

class TacheController extends Controller
{
    /**
     * Affiche toutes les tâches assignées à l'employé connecté
     */
    public function mesTaches()
    {
        $employeId = Auth::guard('employe')->id(); // Assure-toi d'utiliser le bon guard

        $mesTaches = Tache::where('employe_id', $employeId)
                          ->with('projet') // Charge le projet lié
                          ->get();

        return view('employe.mesTaches', compact('mesTaches'));
    }

    /**
     * Méthodes CRUD pour admin (exemple)
     */
    public function store(Request $request)
    {
        // Création d'une tâche par l'admin
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required',
            'priorite'    => 'required',
            'projet_id'   => 'required|exists:projets,id',
            'employe_id'  => 'nullable|exists:employes,id',
            'deadline'    => 'nullable|date',
        ]);

        Tache::create([
            'titre'            => $request->titre,
            'description'      => $request->description,
            'status'           => $request->status,
            'priorite'         => $request->priorite,
            'projet_id'        => $request->projet_id,
            'employe_id'       => $request->employe_id,
            'administrateur_id'=> Auth::guard('admin')->id(),
            'deadline'         => $request->deadline,
        ]);

        return redirect()->back()->with('success', 'Tâche créée avec succès !');
    }
    public function show($id)
    {
        $tache = Tache::find($id);
        if (!$tache) {
            abort(404);
        }
        return view('Admin.taches.show', compact('tache'));
    }
}
