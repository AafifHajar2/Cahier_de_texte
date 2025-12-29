<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professeur;
use App\Models\Module;
use App\Models\Groupe;
use App\Models\CahierTexte;
use Illuminate\Support\Facades\Auth;

class ProfesseurController extends Controller
{
    public function dashboard()
    {
        $professeur = Auth::guard('professeur')->user();
        $cahiers = CahierTexte::where('professeur_id', $professeur->id)
            ->with(['module', 'groupe'])
            ->orderBy('date', 'desc')
            ->paginate(10);
        
        return view('professeur.dashboard', compact('professeur', 'cahiers'));
    }

    public function createCahierTexte()
    {
        $professeur = Auth::guard('professeur')->user();
        $modules = $professeur->modules;
        $groupes = $professeur->groupes;
        
        return view('professeur.cahier.create', compact('modules', 'groupes'));
    }

    public function storeCahierTexte(Request $request)
    {
        $professeur = Auth::guard('professeur')->user();
        
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'groupe_id' => 'required|exists:groupes,id',
            'date' => 'required|date',
            'type_session' => 'required|in:cours,TP',
            'contenu' => 'required|string',
            'remarques' => 'nullable|string',
        ]);

        // Vérifier que le professeur est assigné à ce module et ce groupe
        if (!$professeur->modules->contains($request->module_id)) {
            return back()->withErrors(['module_id' => 'Vous n\'êtes pas assigné à ce module.']);
        }

        if (!$professeur->groupes->contains($request->groupe_id)) {
            return back()->withErrors(['groupe_id' => 'Vous n\'êtes pas assigné à ce groupe.']);
        }

        $cahier = new CahierTexte();
        $cahier->professeur_id = $professeur->id;
        $cahier->module_id = $request->module_id;
        $cahier->groupe_id = $request->groupe_id;
        $cahier->date = $request->date;
        $cahier->type_session = $request->type_session;
        $cahier->contenu = $request->contenu;
        $cahier->remarques = $request->remarques;
        $cahier->save();

        return redirect()->route('professeur.dashboard')->with('success', 'Cahier de texte créé avec succès.');
    }

    public function showCahierTexte($id)
    {
        $professeur = Auth::guard('professeur')->user();
        $cahier = CahierTexte::with(['module', 'groupe'])
            ->where('professeur_id', $professeur->id)
            ->findOrFail($id);
        
        return view('professeur.cahier.show', compact('cahier'));
    }

    public function editCahierTexte($id)
    {
        $professeur = Auth::guard('professeur')->user();
        $cahier = CahierTexte::where('professeur_id', $professeur->id)
            ->findOrFail($id);
        
        $modules = $professeur->modules;
        $groupes = $professeur->groupes;
        
        return view('professeur.cahier.edit', compact('cahier', 'modules', 'groupes'));
    }

    public function updateCahierTexte(Request $request, $id)
    {
        $professeur = Auth::guard('professeur')->user();
        $cahier = CahierTexte::where('professeur_id', $professeur->id)
            ->findOrFail($id);
        
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'groupe_id' => 'required|exists:groupes,id',
            'date' => 'required|date',
            'type_session' => 'required|in:cours,TP',
            'contenu' => 'required|string',
            'remarques' => 'nullable|string',
        ]);

        $cahier->module_id = $request->module_id;
        $cahier->groupe_id = $request->groupe_id;
        $cahier->date = $request->date;
        $cahier->type_session = $request->type_session;
        $cahier->contenu = $request->contenu;
        $cahier->remarques = $request->remarques;
        $cahier->save();

        return redirect()->route('professeur.dashboard')->with('success', 'Cahier de texte modifié avec succès.');
    }

    public function destroyCahierTexte($id)
    {
        $professeur = Auth::guard('professeur')->user();
        $cahier = CahierTexte::where('professeur_id', $professeur->id)
            ->findOrFail($id);
        
        $cahier->delete();
        return redirect()->route('professeur.dashboard')->with('success', 'Cahier de texte supprimé avec succès.');
    }
}

