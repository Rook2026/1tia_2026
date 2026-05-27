<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CategoryController extends Controller {
     // CATEGORIES
     public function categories(){
        if (Session::has('admin')) {
            $categories = Category::orderBy('name')->get();
            $allActive = $categories->every(fn($category) => $category->status);
            return view('backend.admin.categories', compact('categories', 'allActive'));
         }
        return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
    }

    public function configCategories(Request $request){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        if ($request->has('status')) {
            foreach ($request->input('status') as $categoryId => $status) {
                $category = Category::find($categoryId);
                if ($category) {
                    $category->status = (bool) $status; // Convertir en booléen
                    $category->save();
                }
            }
            return redirect()->route('admin.categories')->with('success', 'Les statuts des catégories ont été mis à jour avec succès.');
        }
        return redirect()->route('admin.categories')->with('error', 'Aucune modification n\'a été apportée.');
    }

    public function addCategory(Request $request){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        // Validation des données
        $request = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',

            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'description.max' => 'La description ne doit pas dépasser 255 caractères.',
        ]);
        Category::create([
            'name' => $request['name'],
            'description' => $request['description'],
            'slug' => Str::slug($request['name']),
            'status' => 1,
        ]);

        // Retourner vers la liste des pays avec un message de succès
        return redirect()->route('admin.categories')->with('success', 'Le pays a été ajouté avec succès.');
    }
    public function updateCategory(Request $request, $id){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return back()->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function deleteCategory($id){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }

        $category = Category::find($id);

        if (!$category) {
            return back()->with('error', 'Cette catégorie n\'existe pas.');
        }

        // Vérification des relations
        if ($category->hotels()->exists() || $category->objects()->exists() || $category->sites()->exists() || $category->events()->exists()) {
            return back()->with('error', 'Impossible de supprimer cette catégorie car elle est utilisée.');
        }

        // Suppression
        $category->delete();

        return back()->with('success', 'La catégorie a été supprimée avec succès.');
    }
}
