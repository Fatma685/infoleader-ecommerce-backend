<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\LigneCommandeController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!


*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::group([
    'middleware' => 'api',
    'prefix' => 'users'
    ],
    function ($router) {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refreshToken', [AuthController::class, 'refresh']);
    Route::get('/user-profile', [AuthController::class, 'userProfile']);
    });

Route::get('users/verify-email', [AuthController::class, 'verifyEmail'])->name('verify.email');

    
Route::middleware('api')->group(function () {
    Route::resource('categorie', CategorieController::class);
});
Route::middleware('api')->group(function () {
    Route::resource('article', ArticleController::class);
});

Route::middleware('api')->group(function () {
    Route::resource('commande', CommandeController::class);
});

Route::middleware('api')->group(function () {
    Route::resource('lignecommande', LigneCommandeController::class);
});

Route::middleware('api')->group(function () {
    Route::resource('users', UserController::class);
});
