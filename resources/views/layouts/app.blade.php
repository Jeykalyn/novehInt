<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Nové Interiors' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=EB+Garamond:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg:#fff7f6;--paper:#ffffff;--paper2:#fff0ee;
            --line:rgba(28,20,20,.10);--line2:rgba(28,20,20,.06);
            --text:rgba(28,20,20,.92);--muted:rgba(28,20,20,.62);
            --nude:#e7b7b6;--nude2:#f0c9c7;
            --shadow:0 18px 50px rgba(35,18,18,.10);
            --shadow2:0 10px 24px rgba(35,18,18,.08);
            --radius:18px;--maxw:1180px;
        }
        *{box-sizing:border-box;margin:0;padding:0;}
        body{
            font-family:Inter,system-ui,-apple-system,sans-serif;
            color:var(--text);background:var(--bg);overflow-x:hidden;
        }
        a{color:inherit;text-decoration:none;}
        button{font-family:inherit;cursor:pointer;}
        .container{max-width:var(--maxw);margin:0 auto;padding:0 18px;}

        /* NAV */
        .nav{
            position:sticky;top:0;z-index:50;
            background:rgba(255,247,246,.86);
            backdrop-filter:blur(10px);
            border-bottom:1px solid var(--line2);
        }
        .nav-inner{
            height:68px;display:flex;
            align-items:center;justify-content:space-between;gap:14px;
        }
        .brand{display:flex;align-items:center;gap:10px;user-select:none;}
        .brand-name{
            font-family:"EB Garamond",serif;
            font-size:22px;font-weight:600;letter-spacing:-.01em;
        }
        .nav-links{display:flex;align-items:center;gap:4px;}
        .nav-link{
            padding:8px 14px;border-radius:999px;
            font-size:13px;font-weight:500;color:var(--muted);
            transition:all .15s;
        }
        .nav-link:hover,.nav-link.active{
            color:var(--text);background:rgba(28,20,20,.05);
        }
        .nav-actions{display:flex;align-items:center;gap:10px;}
        .search{
            display:flex;align-items:center;gap:10px;
            padding:10px 12px;border-radius:999px;
            background:rgba(255,255,255,.78);
            border:1px solid var(--line2);
            box-shadow:0 8px 20px rgba(35,18,18,.05);
            max-width:320px;width:100%;
        }
        .search input{
            width:100%;border:0;outline:0;
            background:transparent;color:var(--text);font-size:13px;
        }
        .search input::placeholder{color:rgba(28,20,20,.45);}
        .btn{
            border:1px solid var(--line2);
            background:rgba(255,255,255,.78);
            color:var(--text);padding:10px 14px;
            border-radius:999px;font-weight:600;
            font-size:13px;cursor:pointer;
            box-shadow:0 8px 20px rgba(35,18,18,.05);
            transition:transform .12s,background .12s;
            white-space:nowrap;
        }
        .btn:active{transform:translateY(1px);}
        .btn-primary{
            border:0;
            background:linear-gradient(135deg,var(--nude2),var(--nude));
            box-shadow:0 14px 30px rgba(231,183,182,.35);
        }
        .btn-primary:hover{opacity:.92;}

        /* FOOTER */
        footer{
            padding:26px 0 42px;
            border-top:1px solid var(--line2);
            color:rgba(28,20,20,.55);font-size:12px;
            background:linear-gradient(180deg,rgba(255,255,255,0) 0%,rgba(255,247,246,.85) 100%);
        }
        .footer-inner{
            display:flex;justify-content:space-between;
            gap:12px;flex-wrap:wrap;
        }

        /* TOAST */
        .toast{
            position:fixed;right:16px;bottom:16px;z-index:200;
            background:rgba(255,255,255,.90);
            border:1px solid var(--line2);border-radius:16px;
            padding:12px 14px;box-shadow:var(--shadow2);
            display:none;max-width:420px;
            color:rgba(28,20,20,.90);font-size:13px;
        }
    </style>

    @stack('styles')
</head>
<body>

<header class="nav">
    <div class="container">
        <div class="nav-inner">
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}"
                     style="width:34px;height:34px;object-fit:contain;"
                     alt="Nové Interiors"
                     onerror="this.style.display='none'">
                <span class="brand-name">Nové Interiors</span>
            </div>

            <nav class="nav-links">
                <a href="{{ route('home') }}"
                   class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('portfolio') }}"
                   class="nav-link {{ request()->routeIs('portfolio') ? 'active' : '' }}">Portfolio</a>
                <a href="{{ route('services') }}"
                   class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                <a href="{{ route('about') }}"
                   class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('contact') }}"
                   class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </nav>

            <div class="nav-actions">
                <div class="search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z"
                              stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <input id="globalSearch" type="text" placeholder="Search projects…"/>
                </div>
                <button class="btn" id="savedBtn">
                    Saved <span id="savedCount">(0)</span>
                </button>
                <a href="{{ route('contact') }}" class="btn btn-primary">
                    Schedule a Consultation
                </a>
            </div>
        </div>
    </div>
</header>

@yield('content')

<footer>
    <div class="container footer-inner">
        <div>© {{ date('Y') }} Nové Interiors — Architecture & Interiors.</div>
        <div>New Jersey · Pennsylvania · Maryland</div>
    </div>
</footer>

<div class="toast" id="toast"></div>

<script>
    const SAVED_KEY = 'nove_saved_v1';
    const getSaved  = () => { try{ return JSON.parse(localStorage.getItem(SAVED_KEY)||'[]'); }catch(e){ return[]; }};
    const setSaved  = (arr) => localStorage.setItem(SAVED_KEY, JSON.stringify(arr));
    const isSaved   = (id)  => getSaved().includes(id);

    const showToast = (html) => {
        const t = document.getElementById('toast');
        t.innerHTML = html;
        t.style.display = 'block';
        clearTimeout(showToast._t);
        showToast._t = setTimeout(() => t.style.display = 'none', 2200);
    };

    const updateSavedCount = () => {
        const el = document.getElementById('savedCount');
        if(el) el.textContent = `(${getSaved().length})`;
    };

    document.getElementById('savedBtn')?.addEventListener('click', () => {
        const n = getSaved().length;
        showToast(n
            ? `You have <b>${n}</b> saved project${n>1?'s':''}.`
            : 'No saved projects yet. Browse the portfolio to save projects!');
    });

    document.getElementById('globalSearch')?.addEventListener('input', e => {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('.card,.p-card').forEach(c => {
            c.style.display = (!q || (c.dataset.search||'').includes(q)) ? '' : 'none';
        });
    });

    updateSavedCount();
</script>

@stack('scripts')
</body>
</html>