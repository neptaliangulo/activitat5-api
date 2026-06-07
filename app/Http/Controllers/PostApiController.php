<?php
// ============================================================
//  app/Http/Controllers/PostApiController.php
//
//  PARTE 2 – Consumo API con Laravel Http::
//  PARTE 3 – Integración con BD propia (sistema de favoritos)
// ============================================================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use App\Models\Favourite;

class PostApiController extends Controller
{
    private const API = 'https://jsonplaceholder.typicode.com/posts';

    // ════════════════════════════════════════════════════════
    //  PARTE 2 — Consumo de la API externa con Http::
    // ════════════════════════════════════════════════════════

    /**
     * GET /posts
     * Obtiene la lista de posts y los muestra en una vista Blade.
     * Marca cuáles ya están guardados como favoritos en la BD.
     */
    public function index()
    {
        try {
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->get(self::API, ['_limit' => 5]);

            $posts = $response->successful() ? $response->json() : [];

        } catch (ConnectionException $e) {
            $posts = [];
        }

        // IDs de favoritos guardados en la BD para marcarlos en la vista
        $favouriteIds = Favourite::pluck('post_id')->toArray();

        return view('posts.index', compact('posts', 'favouriteIds'));
    }

    /**
     * GET /api/posts/{id}
     * Devuelve un post concreto en JSON.
     */
    public function show(int $id)
    {
        try {
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->get(self::API . "/{$id}");

            if ($response->failed()) {
                return response()->json(['error' => 'Post no encontrado'], 404);
            }

            return response()->json([
                'http_status' => $response->status(),
                'data'        => $response->json(),
            ]);

        } catch (ConnectionException $e) {
            return response()->json(['error' => 'No se pudo conectar a la API externa.'], 503);
        }
    }

    /**
     * POST /api/posts
     * Crea un nuevo post en la API externa.
     * Body JSON: { "title": "...", "body": "...", "userId": 1 }
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'body'   => 'required|string',
            'userId' => 'sometimes|integer',
        ]);

        try {
            // Http::post — equivalente a cURL POST con JSON
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->post(self::API, [
                    'title'  => $validated['title'],
                    'body'   => $validated['body'],
                    'userId' => $validated['userId'] ?? 1,
                ]);

            return response()->json([
                'http_status' => $response->status(),
                'enviado'     => $validated,
                'respuesta'   => $response->json(),
            ], $response->status());

        } catch (ConnectionException $e) {
            return response()->json(['error' => 'No se pudo conectar a la API externa.'], 503);
        }
    }

    /**
     * PUT /api/posts/{id}
     * Reemplaza completamente un post en la API externa.
     * Body JSON: { "title": "...", "body": "...", "userId": 1 }
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'body'   => 'required|string',
            'userId' => 'sometimes|integer',
        ]);

        try {
            // Http::put — equivalente a cURL PUT con JSON
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->put(self::API . "/{$id}", [
                    'id'     => $id,
                    'title'  => $validated['title'],
                    'body'   => $validated['body'],
                    'userId' => $validated['userId'] ?? 1,
                ]);

            return response()->json([
                'http_status' => $response->status(),
                'enviado'     => array_merge(['id' => $id], $validated),
                'respuesta'   => $response->json(),
            ], $response->status());

        } catch (ConnectionException $e) {
            return response()->json(['error' => 'No se pudo conectar a la API externa.'], 503);
        }
    }

    /**
     * DELETE /api/posts/{id}
     * Elimina un post en la API externa.
     */
    public function destroy(int $id)
    {
        try {
            // Http::delete — equivalente a cURL DELETE
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->delete(self::API . "/{$id}");

            return response()->json([
                'http_status'  => $response->status(),
                'id_eliminado' => $id,
                'respuesta'    => $response->json(), // {} vacío = correcto
            ], $response->status());

        } catch (ConnectionException $e) {
            return response()->json(['error' => 'No se pudo conectar a la API externa.'], 503);
        }
    }

    // ════════════════════════════════════════════════════════
    //  PARTE 3 — Sistema de favoritos (integración BD propia)
    // ════════════════════════════════════════════════════════

    /**
     * POST /posts/{id}/favourite
     * Guarda un post como favorito en la BD.
     * Evita duplicados con firstOrCreate (unique en BD también).
     */
    public function saveFavourite(Request $request, int $id)
    {
        // firstOrCreate evita insertar duplicados:
        // si ya existe devuelve el registro, si no lo crea
        $favourite = Favourite::firstOrCreate(
            ['post_id' => $id],
            ['title'   => $request->input('title', "Post #{$id}")]
        );

        return response()->json([
            'mensaje'  => $favourite->wasRecentlyCreated
                ? 'Post añadido a favoritos.'
                : 'Este post ya estaba en favoritos.',
            'favorito' => $favourite,
        ]);
    }

    /**
     * GET /favourites
     * Lista todos los favoritos guardados en la BD propia.
     * Vista Blade con botón para eliminar (opcional).
     */
    public function listFavourites()
    {
        $favourites = Favourite::orderByDesc('created_at')->get();

        return view('posts.favourites', compact('favourites'));
    }

    /**
     * DELETE /favourites/{id}  [OPCIONAL — sube la nota]
     * Elimina un favorito de la BD por su post_id.
     */
    public function removeFavourite(int $id)
    {
        $deleted = Favourite::where('post_id', $id)->delete();

        return response()->json([
            'mensaje'      => $deleted ? 'Favorito eliminado correctamente.' : 'No se encontró el favorito.',
            'id_eliminado' => $id,
        ]);
    }
}