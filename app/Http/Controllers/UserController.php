<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        try {
            $User = User::all();
            return response()->json($User);
        } catch (Exception $e) {
            return response()->json("User non disponibles");
        }
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $User = new User([
            'name' =>  $request->input('name'),
            'email' =>  $request->input('email'),
            'password' =>  $request->input('password'),
            'role'=>$request->input('role'),

        ]);
        try {
            $User->save();
            return response()->json($User);
        } catch (Exception $e) {

            return response()->json($e->getMessage());
        }
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Article non trouvé'], 404);
        }

        return response()->json($user);
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $User = User::findOrFail($id);
            $User->update($request->all());
            return response()->json($User);
        } catch (ModelNotFoundException $e) {
            return response()->json($e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        try {
            $User = User::findOrFail($id);
            $User->delete();
            return response()->json("User supprimé avec succées");
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }
}
