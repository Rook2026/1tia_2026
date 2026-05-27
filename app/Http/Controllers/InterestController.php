<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Interest;
use Illuminate\Http\Request;
use App\HasFilters;
use Illuminate\Support\Str;

class InterestController extends Controller
{
        use HasFilters;
    public function __construct(){
        $this->middleware('auth.admin');
    }

    public function interests(Request $request){
        $interests = Interest::all();

        $total = $interests->count();
        $active = $interests->where('status', 1)->count();
        $inactive = $interests->where('status', 0)->count();
        return view('backend.admin.interests', compact('interests', 'total', 'active', 'inactive'));
    }
    public function add(Request $request){
        // Validation dynamique selon la sélection
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255', // Correction ici aussi : icon est du texte (ex: une classe CSS)
        ]);

        // Vérifie si  existe déjà
        if (Interest::where('name', $request->name)->exists()) {
            return back()->with('error', 'Existe déjà !');
        }

        $interest = new Interest();
        $interest->name = $request->name;
        $interest->icon = $request->icon;
        $interest->save();
        return redirect()->route('admin.interests')->with('success', 'Données ajoutées avec succès');
    }

    public function updateStatus($id, Request $request){
        $interest = Interest::find($id);
        if (!$interest) {
            return response()->json(['success' => false, 'message' => 'Introuvable.'], 404);
        }
        $interest->status = $request->input('status');
        $interest->save();
        return response()->json(['success' => true, 'message' => 'Statut mis à jour avec succès.']);
    }

    public function delete($id){
        $interest = Interest::find($id);

        if (!$interest) {
            return back()->with('error', 'Introuvable.');
        }
        $interest->delete();
        return back()->with('success', 'Données supprimées avec succès.');
    }
}
