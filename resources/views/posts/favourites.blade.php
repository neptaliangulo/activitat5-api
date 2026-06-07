{{-- ============================================================
     resources/views/posts/favourites.blade.php
     Lista de favoritos guardados en la BD propia
     ============================================================ --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis favoritos</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #0f1117;
            --surface:  #1a1d27;
            --border:   #2a2d3e;
            --accent:   #6c63ff;
            --accent2:  #ff6584;
            --text:     #e2e8f0;
            --muted:    #64748b;
            --danger:   #ef4444;
            --success:  #10b981;
            --radius:   10px;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        header {
            max-width: 700px;
            margin: 0 auto 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--success), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            padding: .5rem 1.1rem;
            border-radius: var(--radius);
            text-decoration: none;
            font-size: .9rem;
            transition: border-color .2s;
        }
        .btn-back:hover { border-color: var(--accent); }

        .list {
            max-width: 700px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: .8rem;
        }

        .fav-item {
            background: var(--surface);
            border: 1px solid var(--success);
            border-radius: var(--radius);
            padding: 1rem 1.3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .fav-info { flex: 1; }
        .fav-id { font-size: .75rem; color: var(--muted); margin-bottom: .3rem; }
        .fav-title { font-size: .95rem; font-weight: 600; text-transform: capitalize; }

        /* Botón eliminar (OPCIONAL) */
        .btn-delete {
            background: transparent;
            border: 1px solid var(--danger);
            color: var(--danger);
            padding: .35rem .8rem;
            border-radius: 6px;
            font-size: .82rem;
            cursor: pointer;
            flex-shrink: 0;
            transition: background .2s, color .2s;
        }
        .btn-delete:hover { background: var(--danger); color: #fff; }

        .empty {
            max-width: 700px;
            margin: 4rem auto;
            text-align: center;
            color: var(--muted);
        }
        .empty p { margin-bottom: 1.2rem; font-size: 1.1rem; }
    </style>
</head>
<body>

<header>
    <h1>⭐ Mis favoritos</h1>
    <a href="/" class="btn-back">← Volver a posts</a>
</header>

@if($favourites->isEmpty())
    <div class="empty">
        <p>Todavía no tienes ningún favorito guardado.</p>
        <a href="/" class="btn-back">Ir a posts</a>
    </div>
@else
    <div class="list" id="favList">
        @foreach($favourites as $fav)
            <div class="fav-item" id="fav-{{ $fav->post_id }}">
                <div class="fav-info">
                    <p class="fav-id">Post #{{ $fav->post_id }} · guardado {{ $fav->created_at->diffForHumans() }}</p>
                    <p class="fav-title">{{ $fav->title }}</p>
                </div>
                {{-- Botón eliminar favorito (OPCIONAL - sube nota) --}}
                <button class="btn-delete" onclick="removeFavourite({{ $fav->post_id }}, this)">
                    🗑 Eliminar
                </button>
            </div>
        @endforeach
    </div>
@endif

<script>
    const CSRF = '{{ csrf_token() }}';

    /**
     * DELETE /api/favourites/{id}
     * Elimina el favorito de la BD sin recargar la página
     */
    async function removeFavourite(postId, btn) {
        btn.disabled = true;

        try {
            const res = await fetch(`/api/favourites/${postId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
            });

            if (res.ok) {
                // Eliminar la tarjeta del DOM con animación
                const item = document.getElementById(`fav-${postId}`);
                item.style.transition = 'opacity .3s';
                item.style.opacity = '0';
                setTimeout(() => item.remove(), 300);
            } else {
                btn.disabled = false;
            }
        } catch (e) {
            btn.disabled = false;
        }
    }
</script>

</body>
</html>
