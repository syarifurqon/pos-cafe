<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Vibe Cafe POS — @yield('title', 'Dashboard')">
    <title>@yield('title', 'Dashboard') — Vibe Cafe POS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body style="min-height:100vh; display:flex; background:#120e0b;">

    {{-- SIDEBAR --}}
    <aside id="sidebar" style="
        width: 240px; flex-shrink: 0;
        background: #0d0a07;
        border-right: 1px solid rgba(217,119,6,0.12);
        display: flex; flex-direction: column;
        position: fixed; top: 0; left: 0; height: 100vh;
        z-index: 50;
        transition: transform 0.3s;
    ">
        {{-- Logo --}}
        <div style="padding:1.5rem 1.25rem; border-bottom: 1px solid rgba(217,119,6,0.12);">
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <div style="
                    width:40px; height:40px;
                    background:linear-gradient(135deg,#d97706,#92400e);
                    border-radius:10px;
                    display:flex; align-items:center; justify-content:center;
                    flex-shrink:0;
                ">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8h1a4 4 0 0 1 0 8h-1"/>
                        <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                        <line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                    </svg>
                </div>
                <div>
                    <p style="font-weight:700; color:#f5f0eb; font-size:0.95rem; line-height:1.2;">Vibe Cafe</p>
                    <p style="color:#d97706; font-size:0.7rem; font-weight:600; letter-spacing:0.08em;">POS SYSTEM</p>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav style="flex:1; padding:1rem 0.75rem; overflow-y:auto; display:flex; flex-direction:column; gap:0.25rem;">

            <p style="color:#4a3a2a; font-size:0.7rem; font-weight:600; letter-spacing:0.1em; padding:0.5rem 1rem 0.3rem; text-transform:uppercase;">Menu</p>

            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                </svg>
                Kasir / POS
            </a>

            <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                </svg>
                Riwayat Transaksi
            </a>

            <p style="color:#4a3a2a; font-size:0.7rem; font-weight:600; letter-spacing:0.1em; padding:1rem 1rem 0.3rem; text-transform:uppercase;">Manajemen</p>

            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/>
                    <line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
                </svg>
                Kategori
            </a>

            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                Menu / Produk
            </a>
        </nav>

        {{-- User info + logout --}}
        <div style="padding:1rem 0.75rem; border-top:1px solid rgba(217,119,6,0.12);">
            <div style="display:flex; align-items:center; gap:0.75rem; padding:0.75rem; background:rgba(217,119,6,0.06); border-radius:0.75rem; margin-bottom:0.6rem;">
                <div style="width:34px;height:34px; border-radius:50%; background:linear-gradient(135deg,#d97706,#92400e); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <span style="color:#fff; font-weight:700; font-size:0.85rem;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
                <div style="overflow:hidden;">
                    <p style="font-size:0.85rem; font-weight:600; color:#f5f0eb; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ Auth::user()->name }}</p>
                    <p style="font-size:0.7rem; color:#6b5e52; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%; display:flex; align-items:center; gap:0.6rem; padding:0.55rem 1rem; border-radius:0.5rem; color:#9d8e80; font-size:0.85rem; background:none; border:none; cursor:pointer; transition:all 0.2s; font-family:inherit;"
                    onmouseover="this.style.color='#f87171'; this.style.background='rgba(239,68,68,0.08)'"
                    onmouseout="this.style.color='#9d8e80'; this.style.background='none'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div style="flex:1; margin-left:240px; display:flex; flex-direction:column; min-height:100vh;">

        {{-- TOP BAR --}}
        <header style="
            position:sticky; top:0; z-index:40;
            background:rgba(18,14,11,0.85);
            backdrop-filter: blur(12px);
            border-bottom:1px solid rgba(217,119,6,0.1);
            padding:0.9rem 2rem;
            display:flex; align-items:center; justify-content:space-between;
        ">
            <div>
                <h1 style="font-size:1.1rem; font-weight:700; color:#f5f0eb;">@yield('page-title', 'Dashboard')</h1>
                <p style="font-size:0.75rem; color:#6b5e52;">@yield('page-subtitle', '')</p>
            </div>
            <div style="display:flex; align-items:center; gap:1rem;">
                <span style="color:#6b5e52; font-size:0.8rem;" id="currentTime"></span>
            </div>
        </header>

        {{-- Alerts --}}
        @if (session('success'))
        <div id="successAlert" style="
            margin:1.5rem 2rem 0;
            background:rgba(34,197,94,0.1);
            border:1px solid rgba(34,197,94,0.3);
            border-radius:0.75rem;
            padding:0.9rem 1.2rem;
            display:flex; align-items:center; gap:0.6rem;
            animation:fadeInUp 0.3s ease both;
        ">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span style="color:#4ade80; font-size:0.9rem;">{{ session('success') }}</span>
        </div>
        @endif

        {{-- Content --}}
        <main style="flex:1; padding:2rem;">
            @yield('content')
        </main>
    </div>

<script>
    // Live clock
    function updateTime() {
        const el = document.getElementById('currentTime');
        if (el) {
            const now = new Date();
            el.textContent = now.toLocaleString('id-ID', {weekday:'short', day:'numeric', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit'});
        }
    }
    updateTime();
    setInterval(updateTime, 1000);

    // Auto hide success alert
    setTimeout(() => {
        const a = document.getElementById('successAlert');
        if (a) { a.style.opacity='0'; a.style.transition='opacity 0.5s'; setTimeout(()=>a.remove(),500); }
    }, 4000);
</script>
@stack('scripts')
</body>
</html>
