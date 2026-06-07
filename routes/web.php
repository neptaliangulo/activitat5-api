<?php
// ============================================================
//  routes/web.php  –  Rutas con vista Blade
// ============================================================

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostApiController;

// ── Parte 2: vista principal con lista de posts ──────────────
Route::get('/', [PostApiController::class, 'index'])->name('posts.index');

// ── Parte 3: página de favoritos ────────────────────────────
Route::get('/favourites', [PostApiController::class, 'listFavourites'])->name('favourites.index');


// ============================================================
//  routes/api.php  –  Rutas JSON (para probar con Postman)
// ============================================================
//
//  Añade estas rutas en routes/api.php de tu proyecto Laravel.
//  Todas quedan bajo el prefijo /api/ automáticamente.
//
//  Route::get   ('/posts',              [PostApiController::class, 'index']);
//  Route::get   ('/posts/{id}',         [PostApiController::class, 'show']);
//  Route::post  ('/posts',              [PostApiController::class, 'store']);
//  Route::put   ('/posts/{id}',         [PostApiController::class, 'update']);
//  Route::delete('/posts/{id}',         [PostApiController::class, 'destroy']);
//  Route::post  ('/posts/{id}/favourite',[PostApiController::class, 'saveFavourite']);
//  Route::delete('/favourites/{id}',    [PostApiController::class, 'removeFavourite']);
