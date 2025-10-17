<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CategorieController extends Controller
{ 
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $categorie=Categorie::all();
            return response()->json($categorie);
        } catch (Exception $e) {
            return response()->json("Categorie non disponibles");
           }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $categorie = new Categorie([
            'nomcategorie' =>  $request->input('nomcategorie'),
            'designation' =>  $request->input('designation'),
        ]);
    
        try {
            $categorie->save();
            return response()->json($categorie);
        } catch (\Exception $e) {
            return response()->json($e->getMessage()); 
      
        }
    }
    
    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $categorie = Categorie::with('')->findOrFail($id);
            return response()->json($categorie);
        } catch (Exception $e) {
            return response()->json(['error' => 'Categorie not found.'], 404);
         }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $categorie = Categorie::findOrFail($id);
            $categorie->update($request->all());
            return response()->json($categorie);
        } catch (ModelNotFoundException $e) {
            return response()->json($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $categorie = Categorie::findOrFail($id);
            $categorie->delete();
            return response()->json("Categorie supprimé avec succées");
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }
}
