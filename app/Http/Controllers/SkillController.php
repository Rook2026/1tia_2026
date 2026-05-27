<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\HasFilters;
use App\Models\Skill;
use Illuminate\Support\Str;

class SkillController extends Controller {
        use HasFilters;
    public function __construct(){
        $this->middleware('auth.admin');
    }

    public function skills(Request $request){
        $skills = Skill::all();

        $total = $skills->count();
        $active = $skills->where('status', 1)->count();
        $inactive = $skills->where('status', 0)->count();
        return view('backend.admin.skills', compact('skills', 'total', 'active', 'inactive'));
    }
    public function add(Request $request){
        // Validation dynamique selon la sélection
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255', // Correction ici aussi : icon est du texte (ex: une classe CSS)
        ]);

        // Vérifie si existe déjà
        if (Skill::where('name', $request->name)->exists()) {
            return back()->with('error', 'Cette compétence existe déjà.');
        }
        $skill = new Skill();
        $skill->name = $request->name;
        $skill->icon = $request->icon;
        $skill->save();
        return redirect()->route('admin.skills')->with('success', 'Données ajoutées avec succès.');
    }

    public function updateStatus($id, Request $request){
        $skill = Skill::find($id);
        if (!$skill) {
            return response()->json(['success' => false, 'message' => 'Introuvable.'], 404);
        }
        $skill->status = $request->input('status');
        $skill->save();
        return response()->json(['success' => true, 'message' => 'Statut mis à jour avec succès.']);
    }

    public function delete($id){
        $skill = Skill::find($id);

        if (!$skill) {
            return back()->with('error', 'Introuvable.');
        }
        $skill->delete();
        return back()->with('success', 'Données supprimées avec succès.');
    }
}
