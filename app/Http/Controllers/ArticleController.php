<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Exception;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $articles = Article::all();
            return response()->json($articles);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to retrieve articles.'], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $article = new Article([
            'reference' =>  $request->input('reference'),
            'name' =>  $request->input('name'),
            'description' =>  $request->input('description'),
            'qtestock' =>  $request->input('qtestock'),
            'prix' =>  $request->input('prix'),
            'image' =>  $request->input('image'),
            'marque' =>  $request->input('marque'),
            'categorieID' => $request->input('categorieID'),
        ]);

        try {
            $article->save();
            return response()->json($article);
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return response()->json(['message' => 'Article non trouvé'], 404);
        }

        return response()->json($article);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $article = Article::findOrFail($id);
            $article->update($request->all());
            return response()->json($article);
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $article = Article::findOrFail($id);
            $article->delete();
            return response()->json("article supprimé avec succées");
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }
}
