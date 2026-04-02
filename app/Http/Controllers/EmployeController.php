<?php
namespace App\Http\Controllers;

use App\Models\Administrateur;
use App\Models\Commentaire;
use App\Models\AppNotification;   // ✅ AppNotification au lieu de Notification
use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeController extends Controller
{
    // ════════════════════════════════════════════════
    //  DASHBOARD
    // ════════════════════════════════════════════════
    public function dashboard()
    {
        $employe = Auth::guard('employe')->user();

      $stats = [
    'total'    => Tache::where('employe_id', $employe->id)->count(),

    'a_faire'  => Tache::where('employe_id', $employe->id)
                        ->where('status', 'a_faire')
                        ->count(),

    'en_cours' => Tache::where('employe_id', $employe->id)
                        ->where('status', 'en_cours')
                        ->count(),

    'termines' => Tache::where('employe_id', $employe->id)
                        ->where('status', 'termine')
                        ->count(),

    'urgentes' => Tache::where('employe_id', $employe->id)
                        ->where('priorite', 'urgente')
                        ->whereNotIn('status', ['termine'])
                        ->count(),
];

        $mesTaches = Tache::where('employe_id', $employe->id)
                          ->with('projet')
                          ->latest()
                          ->take(6)
                          ->get();

        $notifications = AppNotification::where('employe_id', $employe->id)
                                        ->latest()
                                        ->take(5)
                                        ->get();

        return view('Employe.dashboard', compact('stats', 'mesTaches', 'notifications'));
    }

    // ════════════════════════════════════════════════
    //  MES TÂCHES
    // ════════════════════════════════════════════════
    public function taches(Request $request)
    {
        $employe = Auth::guard('employe')->user();

        $query = Tache::where('employe_id', $employe->id)->with('projet');

        if ($request->status)   $query->where('status', $request->status);
        if ($request->priorite) $query->where('priorite', $request->priorite);

        $taches = $query->latest()->paginate(10);

         return view('Employe.mesTaches.index', compact('taches'));
    }

    public function afficherTache(Tache $tache)
    {
        abort_if($tache->employe_id !== Auth::guard('employe')->id(), 403);

        $tache->load(['projet', 'administrateur', 'commentaires.user']);

        return view('Employe.mesTaches.show', compact('tache'));
    }

    public function mettreAJourStatut(Request $request, Tache $tache)
    {
        abort_if($tache->employe_id !== Auth::guard('employe')->id(), 403);

        $request->validate([
            'status' => 'required|in:a_faire,en_cours,en_revision,termine',
        ], [
            'status.required' => 'Le statut est obligatoire.',
        ]);

        $tache->update(['status' => $request->status]);

        // ── Notifier l'administrateur
        $admin = Administrateur::find($tache->administrateur_id);
        if ($admin) {
            AppNotification::create([
                'titre'             => 'Statut de tâche mis à jour',
                'message'           => Auth::guard('employe')->user()->name
                                       . ' a changé le statut de "'
                                       . $tache->titre . '" en : '
                                       . $tache->fresh()->statusLabel(),
                'type'              => 'info',
                'administrateur_id' => $admin->id,
                'employe_id'        => Auth::guard('employe')->id(),
                'tache_id'          => $tache->id,
            ]);
        }

        return redirect()->back()->with('success', 'Statut mis à jour !');
    }

    // ════════════════════════════════════════════════
    //  COMMENTAIRES
    // ════════════════════════════════════════════════
    public function ajouterCommentaire(Request $request, Tache $tache)
    {
        abort_if($tache->employe_id !== Auth::guard('employe')->id(), 403);

        $request->validate([
            'contenu' => 'required|string|max:1000',
        ], [
            'contenu.required' => 'Le commentaire ne peut pas être vide.',
        ]);

        Commentaire::create([
            'contenu'    => $request->contenu,
            'tache_id'   => $tache->id,
           'employe_id' => Auth::guard('employe')->id(),
        ]);

        return redirect()->back()->with('success', 'Commentaire ajouté !');
    }

    // ════════════════════════════════════════════════
    //  NOTIFICATIONS
    // ════════════════════════════════════════════════
    public function notifications()
    {
        $employe = Auth::guard('employe')->user();

        $notifications = AppNotification::where('employe_id', $employe->id)
                                        ->with(['administrateur', 'tache'])
                                        ->latest()
                                        ->paginate(15);

        // ── Marquer toutes comme lues
        AppNotification::where('employe_id', $employe->id)
                       ->where('is_read', false)
                       ->update(['is_read' => true]);

        return view('Employe.notification.index', compact('notifications'));
    }

    public function marquerCommeLu(AppNotification $notification)
    {
        abort_if($notification->employe_id !== Auth::guard('employe')->id(), 403);

        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
    public function toutMarquerCommeLu()
{
    $employe = Auth::guard('employe')->user();

    AppNotification::where('employe_id', $employe->id)
                   ->where('is_read', false)
                   ->update(['is_read' => true]);

    return back()->with('success', 'Toutes les notifications marquées comme lues.');
}
}
