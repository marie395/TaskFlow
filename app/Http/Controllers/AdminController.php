<?php
namespace App\Http\Controllers;

use App\Models\Administrateur;
use App\Models\Employe;
use App\Models\Projet;
use App\Models\Tache;
use App\Models\AppNotification;  // ✅ AppNotification au lieu de Notification
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // ════════════════════════════════════════════════
    //  DASHBOARD
    // ════════════════════════════════════════════════
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();

        $stats = [
            'projets'  => Projet::where('administrateur_id', $admin->id)->count(),
            'taches'   => Tache::where('administrateur_id', $admin->id)->count(),
            'employes' => Employe::count(),
            'termines' => Tache::where('administrateur_id', $admin->id)
                               ->where('status', 'termine')->count(),
        ];

        $projetsRecents = Projet::where('administrateur_id', $admin->id)
                                ->with('taches')
                                ->latest()
                                ->take(5)
                                ->get();

        $tachesRecentes = Tache::where('administrateur_id', $admin->id)
                               ->with(['employe', 'projet'])
                               ->latest()
                               ->take(8)
                               ->get();

        return view('admin.dashboard', compact('stats', 'projetsRecents', 'tachesRecentes'));
    }

    // ════════════════════════════════════════════════
    //  PROJETS
    // ════════════════════════════════════════════════
    public function projets()
    {
        $projets = Projet::where('administrateur_id', Auth::guard('admin')->id())
                         ->with('taches')
                         ->latest()
                         ->paginate(10);

        return view('admin.projet.index', compact('projets'));
    }

    public function creerProjet()
    {
        return view('admin.projet.create');
    }

    public function sauvegarderProjet(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string',
            'status'      => 'required|in:en_attente,en_cours,termine,annule',
            'deadline'    => 'nullable|date',
        ], [
            'name.required'   => 'Le nom du projet est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
        ]);

        Projet::create([
            'name'              => $request->name,
            'description'       => $request->description,
            'status'            => $request->status,
            'deadline'          => $request->deadline,
            'administrateur_id' => Auth::guard('admin')->id(),
        ]);

        return redirect()->route('admin.projets')
                         ->with('success', 'Projet créé avec succès !');
    }

    public function editerProjet(Projet $projet)
    {
        abort_if($projet->administrateur_id !== Auth::guard('admin')->id(), 403);

        return view('admin.projet.edit', compact('projet'));
    }

    public function mettreAJourProjet(Request $request, Projet $projet)
    {
        abort_if($projet->administrateur_id !== Auth::guard('admin')->id(), 403);

        $request->validate([
            'name'     => 'required|string|max:150',
            'status'   => 'required|in:en_attente,en_cours,termine,annule',
            'deadline' => 'nullable|date',
        ]);

        $projet->update([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => $request->status,
            'deadline'    => $request->deadline,
        ]);

        return redirect()->route('admin.projets')
                         ->with('success', 'Projet mis à jour !');
    }

    public function supprimerProjet(Projet $projet)
    {
        abort_if($projet->administrateur_id !== Auth::guard('admin')->id(), 403);

        $projet->delete();

        return redirect()->route('admin.projets')
                         ->with('success', 'Projet supprimé.');
    }

    // ════════════════════════════════════════════════
    //  TÂCHES
    // ════════════════════════════════════════════════
    public function taches()
    {
        $taches = Tache::where('administrateur_id', Auth::guard('admin')->id())
                       ->with(['projet', 'employe'])
                       ->latest()
                       ->paginate(10);

        $employes = Employe::all();
        $projets  = Projet::where('administrateur_id', Auth::guard('admin')->id())->get();

        return view('admin.taches.index', compact('taches', 'employes', 'projets'));
    }

    public function createTache()
    {
        $employes = Employe::all();
        $projets  = Projet::where('administrateur_id', Auth::guard('admin')->id())->get();

        return view('admin.taches.create', compact('employes', 'projets'));
    }

    public function sauvegarderTache(Request $request)
    {
        $request->validate([
            'titre'      => 'required|string|max:200',
            'projet_id'  => 'required|exists:projets,id',
            'employe_id' => 'nullable|exists:employes,id',
            'priorite'   => 'required|in:basse,normale,haute,urgente',
            'status'     => 'required|in:a_faire,en_cours,en_revision,termine',
            'deadline'   => 'nullable|date',
        ], [
            'titre.required'     => 'Le titre est obligatoire.',
            'projet_id.required' => 'Veuillez choisir un projet.',
            'priorite.required'  => 'La priorité est obligatoire.',
            'status.required'    => 'Le statut est obligatoire.',
        ]);

        $tache = Tache::create([
            'titre'             => $request->titre,
            'description'       => $request->description,
            'projet_id'         => $request->projet_id,
            'employe_id'        => $request->employe_id,
            'priorite'          => $request->priorite,
            'status'            => $request->status,
            'deadline'          => $request->deadline,
            'administrateur_id' => Auth::guard('admin')->id(),
        ]);

        // ── Notification automatique à l'employé assigné
        if ($tache->employe_id) {
            AppNotification::create([
                'titre'             => 'Nouvelle tâche assignée',
                'message'           => 'La tâche "' . $tache->titre . '" vous a été assignée.',
                'type'              => 'tache',
                'administrateur_id' => Auth::guard('admin')->id(),
                'employe_id'        => $tache->employe_id,
                'tache_id'          => $tache->id,
            ]);
        }

        return redirect()->route('admin.taches')
                         ->with('success', 'Tâche créée et employé notifié !');
    }

    public function afficherTache(Tache $tache)
    {
        abort_if($tache->administrateur_id !== Auth::guard('admin')->id(), 403);

        $tache->load(['projet', 'employe', 'commentaires.employe']);

        return view('admin.taches.show', compact('tache'));
    }

    public function editerTache(Tache $tache)
    {
        abort_if($tache->administrateur_id !== Auth::guard('admin')->id(), 403);

        $employes = Employe::all();
        $projets  = Projet::where('administrateur_id', Auth::guard('admin')->id())->get();

        return view('admin.taches.edit', compact('tache', 'employes', 'projets'));
    }

    public function mettreAJourTache(Request $request, Tache $tache)
    {
        abort_if($tache->administrateur_id !== Auth::guard('admin')->id(), 403);

        $ancienEmploye = $tache->employe_id;

        $request->validate([
            'titre'     => 'required|string|max:200',
            'projet_id' => 'required|exists:projets,id',
            'priorite'  => 'required|in:basse,normale,haute,urgente',
            'status'    => 'required|in:a_faire,en_cours,en_revision,termine',
        ]);

        $tache->update([
            'titre'       => $request->titre,
            'description' => $request->description,
            'projet_id'   => $request->projet_id,
            'employe_id'  => $request->employe_id,
            'priorite'    => $request->priorite,
            'status'      => $request->status,
            'deadline'    => $request->deadline,
        ]);

        // ── Notifier si l'employé assigné a changé
        if ($request->employe_id && $request->employe_id != $ancienEmploye) {
            AppNotification::create([
                'titre'             => 'Tâche re-assignée',
                'message'           => 'La tâche "' . $tache->titre . '" vous a été assignée.',
                'type'              => 'tache',
                'administrateur_id' => Auth::guard('admin')->id(),
                'employe_id'        => $request->employe_id,
                'tache_id'          => $tache->id,
            ]);
        }

        return redirect()->route('admin.taches')
                         ->with('success', 'Tâche mise à jour !');
    }

    public function supprimerTache(Tache $tache)
    {
        abort_if($tache->administrateur_id !== Auth::guard('admin')->id(), 403);

        $tache->delete();

        return redirect()->route('admin.taches')
                         ->with('success', 'Tâche supprimée.');
    }

    // ════════════════════════════════════════════════
    //  NOTIFICATIONS
    // ════════════════════════════════════════════════
    public function Appnotifications()
    {
        $employes = Employe::all();
        $taches   = Tache::where('administrateur_id', Auth::guard('admin')->id())->get();

        $Appnotifications = AppNotification::where('administrateur_id', Auth::guard('admin')->id())
                                        ->with(['employe', 'tache'])
                                        ->latest()
                                        ->paginate(10);

        return view('admin.Appnotification', compact('employes', 'taches', 'Appnotifications'));
    }

    public function envoyerAppnotification(Request $request)
    {
        $request->validate([
            'titre'      => 'required|string|max:150',
            'message'    => 'required|string',
            'type'       => 'required|in:info,tache,alerte,succes',
            'employe_id' => 'required|exists:employes,id',
        ], [
            'titre.required'      => 'Le titre est obligatoire.',
            'message.required'    => 'Le message est obligatoire.',
            'employe_id.required' => 'Veuillez choisir un employé.',
        ]);

        AppNotification::create([
            'titre'             => $request->titre,
            'message'           => $request->message,
            'type'              => $request->type,
            'administrateur_id' => Auth::guard('admin')->id(),
            'employe_id'        => $request->employe_id,
            'tache_id'          => $request->tache_id ?: null,
        ]);

        return redirect()->route('admin.Appnotifications')
                         ->with('success', 'Notification envoyée avec succès !');
    }

    // ════════════════════════════════════════════════
    //  EMPLOYÉS
    // ════════════════════════════════════════════════
    public function employes()
    {
        $employes = Employe::withCount('taches')->latest()->get();

        return view('admin.employe', compact('employes'));
    }
}
