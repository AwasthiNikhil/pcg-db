<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\UserSettingController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserItemController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Admin\StatController;
use App\Http\Controllers\Admin\TopupController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response()->json(['message' => 'Welcome to the API!']);
});


// auth routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', [AuthController::class, 'user']);
    Route::post('addCoin', [AuthController::class, 'addCoin']);
    Route::post('subCoin', [AuthController::class, 'subCoin']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
});

//score routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('scores', [ScoreController::class, 'store']); // submit new score
    Route::get('scores', [ScoreController::class, 'index']); // current user score history
    Route::get('leaderboard', [ScoreController::class, 'leaderboard']); // global top scores
});

// setting routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('settings', [UserSettingController::class, 'show']);
    Route::put('settings', [UserSettingController::class, 'update']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('items', [ItemController::class, 'index']);
    Route::get('items/{id}', [ItemController::class, 'show']);
});

// item routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('inventory', [UserItemController::class, 'index']);
    Route::post('inventory', [UserItemController::class, 'addItem']);
    Route::post('inventory/remove', [UserItemController::class, 'removeItem']);
    Route::post('inventory/spend', [UserItemController::class, 'spend']);
    Route::post('shop/buy', [ShopController::class, 'buy']);
    Route::put('skin', [ShopController::class, 'equipSkin']);
    Route::put('character', [ShopController::class, 'character']);
});


/* Admin routes. Called by the admin dashboard, which logs in with a
   session (admin guard), so they run the web stack (session + CSRF) and
   require an authenticated admin. Previously public: anyone could list
   players, ban them or add coins. */
Route::middleware(['web', 'auth:admin'])->group(function () {
    Route::get('/players', [PlayerController::class, 'getAllPlayers']);
    Route::get('/players/{player}', [PlayerController::class, 'show']);
    Route::post('/players/{player}/{action}', [PlayerController::class, 'toggleBanPlayer']);

    Route::get('/admin/stats', [StatController::class, 'getStats']);

    Route::get('/admin/users/search', [TopupController::class, 'searchUsers']);
    Route::post('/admin/topup', [TopupController::class, 'addCoins']);
});

