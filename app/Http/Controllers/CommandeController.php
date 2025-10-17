<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $commande = Commande::with('lignes','users')->get();
            return response()->json($commande);
        } catch (Exception $e) {
            return response()->json("Commande non disponibles");
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {dd($request->all());
        $commande = new Commande([
            'total' => $request->input('total'),
            'dateCommande' => $request->input('dateCommande'),
            'userID' => $request->input('userID'),
        ]);
    
        try {
            // Enregistrer la commande
            $commande->save();
    
            // Enregistrer les lignes de commande
            if ($request->has('lignes') && is_array($request->input('lignes'))) {
                foreach ($request->input('lignes') as $ligne) {
                    $commande->lignes()->create([
                        'articleID' => $ligne['articleID'],
                        'qty' => $ligne['qty'],
                        'prix' => $ligne['prix'],
                        'total' => $ligne['total'],
                    ]);
                }
            }
    
            return response()->json(['message' => 'Commande créée avec succès', 'commande' => $commande], 201);
        } catch (Exception $e) {
            return response()->json(['error' => 'Erreur lors de la création de la commande.', 'details' => $e->getMessage()], 500);
        }
    }
    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $commande = Commande::with('lignes')->findOrFail($id);
            return response()->json($commande);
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
            $commande = Commande::findOrFail($id);
            $commande->update($request->all());
            return response()->json($commande);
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
            $commande = Commande::findOrFail($id);
            $commande->delete();
            return response()->json("Commande supprimé avec succées");
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }
}
