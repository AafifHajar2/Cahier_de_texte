<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professeur;
use App\Models\Groupe;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Matiere;
use App\Models\CahierTexte;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    
    public function indexProfesseurs()
    {
        $professeurs = Professeur::paginate(10);
        return view('admin.professeurs.index', compact('professeurs'));
    }

    public function createProfesseur()
    {
        return view('admin.professeurs.create');
    }

    public function storeProfesseur(Request $request)
    {
        $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email|unique:professeurs',
            'password' => 'required|min:6',
        ]);

        $professeur = new Professeur();
        $professeur->firstName = $request->firstName;
        $professeur->lastName = $request->lastName;
        $professeur->email = $request->email;
        $professeur->password = Hash::make($request->password);
        $professeur->save();

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur créé avec succès.');
    }

    public function showProfesseur($id)
    {
        $professeur = Professeur::findOrFail($id);
        return view('admin.professeurs.show', compact('professeur'));
    }

    public function updateProfesseur(Request $request, $id)
    {
        $professeur = Professeur::findOrFail($id);
        
        $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email|unique:professeurs,email,' . $id,
        ]);

        $professeur->firstName = $request->firstName;
        $professeur->lastName = $request->lastName;
        $professeur->email = $request->email;
        
        if ($request->password) {
            $professeur->password = Hash::make($request->password);
        }
        
        $professeur->save();

        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur modifié avec succès.');
    }

    public function destroyProfesseur($id)
    {
        $professeur = Professeur::findOrFail($id);
        $professeur->delete();
        return redirect()->route('admin.professeurs.index')->with('success', 'Professeur supprimé avec succès.');
    }

    // Gestion des filières
    public function indexFilieres()
    {
        $filieres = Filiere::paginate(10);
        return view('admin.filieres.index', compact('filieres'));
    }

    public function createFiliere()
    {
        return view('admin.filieres.create');
    }

    public function storeFiliere(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $filiere = new Filiere();
        $filiere->nom = $request->nom;
        $filiere->description = $request->description;
        $filiere->save();

        return redirect()->route('admin.filieres.index')->with('success', 'Filière créée avec succès.');
    }

    public function showFiliere($id)
    {
        $filiere = Filiere::findOrFail($id);
        return view('admin.filieres.show', compact('filiere'));
    }

    public function updateFiliere(Request $request, $id)
    {
        $filiere = Filiere::findOrFail($id);
        
        $request->validate([
            'nom' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $filiere->nom = $request->nom;
        $filiere->description = $request->description;
        $filiere->save();

        return redirect()->route('admin.filieres.index')->with('success', 'Filière modifiée avec succès.');
    }

    public function destroyFiliere($id)
    {
        $filiere = Filiere::findOrFail($id);
        $filiere->delete();
        return redirect()->route('admin.filieres.index')->with('success', 'Filière supprimée avec succès.');
    }

    // Gestion des groupes
    public function indexGroupes()
    {
        $groupes = Groupe::with('filiere')->paginate(10);
        return view('admin.groupes.index', compact('groupes'));
    }

    public function createGroupe()
    {
        $filieres = Filiere::all();
        return view('admin.groupes.create', compact('filieres'));
    }

    public function storeGroupe(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $groupe = new Groupe();
        $groupe->nom = $request->nom;
        $groupe->filiere_id = $request->filiere_id;
        $groupe->save();

        return redirect()->route('admin.groupes.index')->with('success', 'Groupe créé avec succès.');
    }

    public function showGroupe($id)
    {
        $groupe = Groupe::with('filiere')->findOrFail($id);
        return view('admin.groupes.show', compact('groupe'));
    }

    public function updateGroupe(Request $request, $id)
    {
        $groupe = Groupe::findOrFail($id);
        
        $request->validate([
            'nom' => 'required|string',
            'filiere_id' => 'required|exists:filieres,id',
        ]);

        $groupe->nom = $request->nom;
        $groupe->filiere_id = $request->filiere_id;
        $groupe->save();

        return redirect()->route('admin.groupes.index')->with('success', 'Groupe modifié avec succès.');
    }

    public function destroyGroupe($id)
    {
        $groupe = Groupe::findOrFail($id);
        $groupe->delete();
        return redirect()->route('admin.groupes.index')->with('success', 'Groupe supprimé avec succès.');
    }

    // Gestion des matières
    public function indexMatieres()
    {
        $matieres = Matiere::paginate(10);
        return view('admin.matieres.index', compact('matieres'));
    }

    public function createMatiere()
    {
        return view('admin.matieres.create');
    }

    public function storeMatiere(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $matiere = new Matiere();
        $matiere->nom = $request->nom;
        $matiere->description = $request->description;
        $matiere->save();

        return redirect()->route('admin.matieres.index')->with('success', 'Matière créée avec succès.');
    }

    public function showMatiere($id)
    {
        $matiere = Matiere::findOrFail($id);
        return view('admin.matieres.show', compact('matiere'));
    }

    public function updateMatiere(Request $request, $id)
    {
        $matiere = Matiere::findOrFail($id);
        
        $request->validate([
            'nom' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $matiere->nom = $request->nom;
        $matiere->description = $request->description;
        $matiere->save();

        return redirect()->route('admin.matieres.index')->with('success', 'Matière modifiée avec succès.');
    }

    public function destroyMatiere($id)
    {
        $matiere = Matiere::findOrFail($id);
        $matiere->delete();
        return redirect()->route('admin.matieres.index')->with('success', 'Matière supprimée avec succès.');
    }

    // Gestion des modules
    public function indexModules()
    {
        $modules = Module::with('matiere')->paginate(10);
        return view('admin.modules.index', compact('modules'));
    }

    public function createModule()
    {
        $matieres = Matiere::all();
        return view('admin.modules.create', compact('matieres'));
    }

    public function storeModule(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'description' => 'nullable|string',
            'matiere_id' => 'required|exists:matieres,id',
        ]);

        $module = new Module();
        $module->nom = $request->nom;
        $module->description = $request->description;
        $module->matiere_id = $request->matiere_id;
        $module->save();

        return redirect()->route('admin.modules.index')->with('success', 'Module créé avec succès.');
    }

    public function showModule($id)
    {
        $module = Module::with('matiere')->findOrFail($id);
        return view('admin.modules.show', compact('module'));
    }

    public function updateModule(Request $request, $id)
    {
        $module = Module::findOrFail($id);
        
        $request->validate([
            'nom' => 'required|string',
            'description' => 'nullable|string',
            'matiere_id' => 'required|exists:matieres,id',
        ]);

        $module->nom = $request->nom;
        $module->description = $request->description;
        $module->matiere_id = $request->matiere_id;
        $module->save();

        return redirect()->route('admin.modules.index')->with('success', 'Module modifié avec succès.');
    }

    public function destroyModule($id)
    {
        $module = Module::findOrFail($id);
        $module->delete();
        return redirect()->route('admin.modules.index')->with('success', 'Module supprimé avec succès.');
    }

    // Assignation professeurs-modules
    public function indexAssignations()
    {
        $professeurs = Professeur::with(['modules', 'groupes'])->paginate(10);
        return view('admin.assignations.index', compact('professeurs'));
    }

    public function createAssignation($professeurId)
    {
        $professeur = Professeur::findOrFail($professeurId);
        $modules = Module::all();
        $groupes = Groupe::all();
        return view('admin.assignations.create', compact('professeur', 'modules', 'groupes'));
    }

    public function storeAssignation(Request $request, $professeurId)
    {
        $professeur = Professeur::findOrFail($professeurId);
        
        if ($request->modules) {
            $professeur->modules()->sync($request->modules);
        }
        
        if ($request->groupes) {
            $professeur->groupes()->sync($request->groupes);
        }

        return redirect()->route('admin.assignations.index')->with('success', 'Assignations mises à jour avec succès.');
    }

    // Consultation des cahiers de texte
    public function indexCahiersTexte()
    {
        $cahiers = CahierTexte::with(['professeur', 'module', 'groupe'])->orderBy('date', 'desc')->paginate(10);
        return view('admin.cahiers.index', compact('cahiers'));
    }

    public function showCahierTexte($id)
    {
        $cahier = CahierTexte::with(['professeur', 'module', 'groupe'])->findOrFail($id);
        return view('admin.cahiers.show', compact('cahier'));
    }
}

