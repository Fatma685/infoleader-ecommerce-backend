<?php

namespace App\Http\Controllers;

use App\Models\LigneCommande;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class LigneCommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $LigneCommande = LigneCommande::all();
            return response()->json($LigneCommande);
        } catch (Exception $e) {
            return response()->json("LigneCommande non disponibles");
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $LigneCommande = new LigneCommande([
            'commandeID' =>  $request->input('commandeID'),
            'articleID' =>  $request->input('articleID'),
            'prix' =>  $request->input('price'),
            'qty' =>  $request->input('qty'),
            'total' =>  $request->input('total'),

        ]);
        try {
            $LigneCommande->save();
            return response()->json($LigneCommande);
        } catch (Exception $e) {

            return response()->json($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        try {
            $LigneCommande = LigneCommande::with('')->findOrFail($id);
            return response()->json($LigneCommande);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Commande not found.'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $LigneCommande = LigneCommande::findOrFail($id);
            $LigneCommande->update($request->all());
            return response()->json($LigneCommande);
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
            $LigneCommande = LigneCommande::findOrFail($id);
            $LigneCommande->delete();
            return response()->json("LigneCommande supprimé avec succées");
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }
}
