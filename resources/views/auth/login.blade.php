<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Vibe Cafe POS - Point of Sale System">
    <title>Login — Vibe Cafe POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="min-height:100vh; display:flex; align-items:stretch; background:#0d0a07;">

<div style="display:flex; width:100%; min-height:100vh;">

    {{-- LEFT: Decorative Panel --}}
    <div style="
        flex: 1;
        background: linear-gradient(160deg, #1c0f05 0%, #2d1a08 40%, #0d0a07 100%);
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 3rem; position: relative; overflow: hidden;
    " class="hidden lg:flex">

        {{-- Background orbs --}}
        <div style="position:absolute; width:400px; height:400px; border-radius:50%;
            background: radial-gradient(circle, rgba(217,119,6,0.15) 0%, transparent 70%);
            top: -80px; left: -80px;"></div>
        <div style="position:absolute; width:300px; height:300px; border-radius:50%;
            background: radial-gradient(circle, rgba(180,83,9,0.1) 0%, transparent 70%);
            bottom: -60px; right: -60px;"></div>

        {{-- Grid pattern --}}
        <div style="position:absolute; inset:0; opacity:0.04;
            background-image: linear-gradient(#d97706 1px, transparent 1px), linear-gradient(90deg, #d97706 1px, transparent 1px);
            background-size: 40px 40px;"></div>

        <div style="position:relative; text-align:center; max-width:420px;" class="animate-fadeInUp">
            {{-- Logo / Icon --}}
            <div style="
                width: 90px; height: 90px;
                background: linear-gradient(135deg, #d97706, #92400e);
                border-radius: 24px;
                display: flex; align-items: center; justify-content: center;
                margin: 0 auto 2rem;
                box-shadow: 0 20px 40px rgba(217,119,6,0.35);
            " class="animate-pulse-glow">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8h1a4 4 0 0 1 0 8h-1"/>
                    <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                    <line x1="6" y1="1" x2="6" y2="4"/>
                    <line x1="10" y1="1" x2="10" y2="4"/>
                    <line x1="14" y1="1" x2="14" y2="4"/>
                </svg>
            </div>

            <h1 style="font-size:2.5rem; font-weight:800; color:#f5f0eb; line-height:1.2; margin-bottom:1rem;">
                Vibe <span style="color:#d97706;">Cafe</span><br>POS System
            </h1>
            <p style="color:#9d8e80; font-size:1rem; line-height:1.7;">
                Kelola penjualan cafe Anda dengan mudah, cepat, dan akurat. 
                Sistem kasir modern untuk bisnis yang tumbuh.
            </p>

            {{-- Feature pills --}}
            <div style="display:flex; flex-wrap:wrap; gap:0.6rem; justify-content:center; margin-top:2rem;">
                @foreach(['🧾 Kasir Cepat', '📊 Laporan Real-time', '🗂️ Manajemen Menu', '🖨️ Cetak Struk'] as $feat)
                <span style="
                    background: rgba(217,119,6,0.12);
                    border: 1px solid rgba(217,119,6,0.25);
                    color: #fbbf24;
                    padding: 0.3rem 0.9rem;
                    border-radius: 9999px;
                    font-size: 0.8rem;
                    font-weight: 500;
                ">{{ $feat }}</span>
                @endforeach
            </div>
        </div>

        {{-- Bottom text --}}
        <p style="position:absolute; bottom:2rem; color:#4a3a2a; font-size:0.75rem;">
            © {{ date('Y') }} Vibe Cafe POS. All rights reserved.
        </p>
    </div>

    {{-- RIGHT: Login Form --}}
    <div style="
        width: 100%; max-width: 480px;
        background: #120e0b;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 2.5rem 2.5rem;
        border-left: 1px solid rgba(217,119,6,0.12);
        position: relative;
    ">
        {{-- Mobile logo --}}
        <div class="lg:hidden" style="margin-bottom:2rem; text-align:center;">
            <div style="width:64px;height:64px; background:linear-gradient(135deg,#d97706,#92400e); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                    <line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                </svg>
            </div>
            <h2 style="font-weight:700; color:#f5f0eb;">Vibe Cafe POS</h2>
        </div>

        <div style="width:100%; max-width:360px;" class="animate-fadeInUp">
            <h2 style="font-size:1.8rem; font-weight:700; color:#f5f0eb; margin-bottom:0.4rem;">Selamat Datang</h2>
            <p style="color:#6b5e52; font-size:0.9rem; margin-bottom:2.2rem;">Masuk ke akun Anda untuk melanjutkan</p>

            {{-- Error Alert --}}
            @if ($errors->any())
            <div style="
                background: rgba(239,68,68,0.1);
                border: 1px solid rgba(239,68,68,0.3);
                border-radius: 0.75rem;
                padding: 0.9rem 1.1rem;
                margin-bottom: 1.5rem;
                display: flex; align-items: flex-start; gap: 0.6rem;
            ">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2" style="flex-shrink:0; margin-top:1px;">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>
                    @foreach($errors->all() as $error)
                    <p style="color:#f87171; font-size:0.85rem; margin:0;">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                {{-- Email --}}
                <div style="margin-bottom:1.2rem;">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div style="position:relative;">
                        <span style="position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:#6b5e52;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            class="form-input @error('email') border-red-500 @enderror"
                            style="padding-left:2.5rem;"
                            placeholder="admin@cafe.com" required autofocus autocomplete="username">
                    </div>
                </div>

                {{-- Password --}}
                <div style="margin-bottom:1.8rem;">
                    <label class="form-label" for="password">Password</label>
                    <div style="position:relative;">
                        <span style="position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:#6b5e52;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input id="password" type="password" name="password"
                            class="form-input"
                            style="padding-left:2.5rem; padding-right:2.8rem;"
                            placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" id="togglePassword"
                            style="position:absolute; right:0.9rem; top:50%; transform:translateY(-50%); color:#6b5e52; background:none; border:none; cursor:pointer; padding:0;">
                            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" id="loginBtn" class="btn-primary" style="width:100%; padding:0.85rem; font-size:1rem;">
                    Masuk ke Sistem
                </button>
            </form>

            <p style="text-align:center; color:#4a3a2a; font-size:0.8rem; margin-top:2rem;">
                Hubungi administrator jika Anda lupa akses.
            </p>
        </div>
    </div>
</div>

<script>
    const btn = document.getElementById('togglePassword');
    const pw  = document.getElementById('password');
    if (btn) btn.addEventListener('click', () => {
        pw.type = pw.type === 'password' ? 'text' : 'password';
    });
</script>
</body>
</html>
