{{-- ============================================================
     resources/views/posts/index.blade.php
     Vista principal: lista de posts + sistema de favoritos
     ============================================================ --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts — JSONPlaceholder API</title>
    <style>
        /* ── Reset y variables ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0f1117;
            --surface:   #1a1d27;
            --border:    #2a2d3e;
            --accent:    #6c63ff;
            --accent2:   #ff6584;
            --text:      #e2e8f0;
            --muted:     #64748b;
            --success:   #10b981;
            --radius:    10px;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        /* ── Header ── */
        header {
            max-width: 900px;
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
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-fav-page {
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
        .btn-fav-page:hover { border-color: var(--accent); }

        /* ── Filtro ── */
        .search-bar {
            max-width: 900px;
            margin: 0 auto 1.5rem;
        }
        .search-bar input {
            width: 100%;
            padding: .7rem 1rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text);
            font-size: 1rem;
            outline: none;
            transition: border-color .2s;
        }
        .search-bar input:focus { border-color: var(--accent); }

        /* ── Grid de posts ── */
        .grid {
            max-width: 900px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.2rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.2rem;
            display: flex;
            flex-direction: column;
            gap: .8rem;
            transition: border-color .2s, transform .2s;
        }
        .card:hover { border-color: var(--accent); transform: translateY(-2px); }
        .card.is-favourite { border-color: var(--success); }

        .card-id {
            font-size: .75rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .card-title {
            font-size: .95rem;
            font-weight: 600;
            line-height: 1.4;
            text-transform: capitalize;
        }

        .card-body {
            font-size: .82rem;
            color: var(--muted);
            line-height: 1.5;
            flex: 1;
        }

        /* ── Botón favorito ── */
        .btn-fav {
            align-self: flex-start;
            padding: .4rem .9rem;
            border-radius: 6px;
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: opacity .2s;
        }
        .btn-fav:hover { opacity: .85; }

        .btn-fav.add {
            background: var(--accent);
            color: #fff;
        }
        .btn-fav.added {
            background: var(--success);
            color: #fff;
        }

        /* ── Toast ── */
        #toast {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            background: var(--surface);
            border: 1px solid var(--accent);
            color: var(--text);
            padding: .8rem 1.3rem;
            border-radius: var(--radius);
            font-size: .9rem;
            opacity: 0;
            transition: opacity .3s;
            pointer-events: none;
            z-index: 999;
        }
        #toast.show { opacity: 1; }
    </style>
</head>
<body>

<header>
    <h1>📡 Posts API</h1>
    <a href="{{ route('favourites.index') }}" class="btn-fav-page">
        ⭐ Mis favoritos
        @if(count($favouriteIds) > 0)
            <span style="background:var(--accent);color:#fff;border-radius:999px;padding:0 .5rem;font-size:.75rem;">
                {{ count($favouriteIds) }}
            </span>
        @endif
    </a>
</header>

{{-- Filtro de búsqueda (OPCIONAL - sube nota) --}}
<div class="search-bar">
    <input type="text" id="searchInput" placeholder="🔍  Filtrar posts por título..." oninput="filterPosts()">
</div>

<div class="grid" id="postsGrid">
    @forelse($posts as $post)
        @php $isFav = in_array($post['id'], $favouriteIds); @endphp
        <div class="card {{ $isFav ? 'is-favourite' : '' }}" data-title="{{ strtolower($post['title']) }}" id="card-{{ $post['id'] }}">
            <span class="card-id">Post #{{ $post['id'] }}</span>
            <p class="card-title">{{ $post['title'] }}</p>
            <p class="card-body">{{ Str::limit($post['body'], 100) }}</p>

            <button
                class="btn-fav {{ $isFav ? 'added' : 'add' }}"
                id="btn-{{ $post['id'] }}"
                onclick="toggleFavourite({{ $post['id'] }}, '{{ addslashes($post['title']) }}', this)"
                {{ $isFav ? 'disabled' : '' }}>
                {{ $isFav ? '⭐ Guardado' : '☆ Guardar' }}
            </button>
        </div>
    @empty
        <p style="color:var(--muted)">No se encontraron posts.</p>
    @endforelse
</div>

<div id="toast"></div>

<script>
    // Meta token CSRF para las peticiones fetch POST
    const CSRF = '{{ csrf_token() }}';

    /**
     * Llama a POST /api/posts/{id}/favourite
     * Guarda el favorito en la BD sin recargar la página
     */
    async function toggleFavourite(id, title, btn) {
        btn.disabled = true;

        try {
            const res = await fetch(`/api/posts/${id}/favourite`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ title }),
            });

            const data = await res.json();
            showToast(data.mensaje);

            // Actualizar UI
            btn.textContent = '⭐ Guardado';
            btn.classList.replace('add', 'added');
            document.getElementById(`card-${id}`).classList.add('is-favourite');

        } catch (e) {
            showToast('Error al guardar el favorito.');
            btn.disabled = false;
        }
    }

    /**
     * Filtra las tarjetas por título en tiempo real (OPCIONAL)
     */
    function filterPosts() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('.card').forEach(card => {
            card.style.display = card.dataset.title.includes(query) ? '' : 'none';
        });
    }

    /** Muestra un toast de notificación temporal */
    function showToast(msg) {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 3000);
    }
</script>

</body>
</html>
