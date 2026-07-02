<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'EduManage') }} — School Management System</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #0F1629;
            --indigo: #6366F1;
            --indigo-light: #818CF8;
            --slate:  #1E1B4B;
            --muted:  #94A3B8;
            --surface: #F0F2FA;
            --white:  #FFFFFF;
            --emerald: #10B981;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: var(--navy);
            color: var(--white);
            overflow-x: hidden;
        }

        /* ── Layout ── */
        .page {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }
        @media (max-width: 768px) {
            .page { grid-template-columns: 1fr; }
            .visual-side { display: none; }
        }

        /* ── Left: content side ── */
        .content-side {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 3rem;
            background: var(--navy);
            position: relative;
            z-index: 1;
        }

        /* Top nav */
        .top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: .65rem;
        }
        .logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--indigo), var(--indigo-light));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .logo-icon svg { width: 18px; height: 18px; color: #fff; }
        .logo-name {
            font-size: .95rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: -0.01em;
        }
        .logo-name span { color: var(--indigo-light); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .nav-link {
            font-size: .8rem;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            padding: .45rem .9rem;
            border-radius: 8px;
            transition: color .2s, background .2s;
        }
        .nav-link:hover { color: var(--white); background: rgba(255,255,255,.06); }
        .nav-link.primary {
            background: var(--indigo);
            color: var(--white);
            font-weight: 600;
        }
        .nav-link.primary:hover { background: #4F52D9; }

        /* Hero content */
        .hero {
            padding: 2rem 0;
            max-width: 480px;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--indigo-light);
            margin-bottom: 1.5rem;
        }
        .eyebrow-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--emerald);
        }

        .hero-title {
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: -0.035em;
            color: var(--white);
            margin-bottom: 1.25rem;
        }
        .hero-title em {
            font-style: normal;
            background: linear-gradient(135deg, var(--indigo-light), var(--emerald));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-desc {
            font-size: .95rem;
            line-height: 1.7;
            color: var(--muted);
            margin-bottom: 2.5rem;
            font-weight: 400;
        }

        .cta-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: var(--indigo);
            color: var(--white);
            font-size: .85rem;
            font-weight: 700;
            text-decoration: none;
            padding: .8rem 1.6rem;
            border-radius: 10px;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 20px rgba(99,102,241,.35);
        }
        .btn-primary:hover {
            background: #4F52D9;
            transform: translateY(-1px);
            box-shadow: 0 8px 28px rgba(99,102,241,.45);
        }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: var(--muted);
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
            padding: .8rem 1.2rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.1);
            transition: color .2s, border-color .2s;
        }
        .btn-secondary:hover { color: var(--white); border-color: rgba(255,255,255,.25); }

        /* Feature pills */
        .features {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            margin-top: 2.5rem;
        }
        .feature-pill {
            display: flex;
            align-items: center;
            gap: .4rem;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 20px;
            padding: .35rem .9rem;
            font-size: .72rem;
            font-weight: 500;
            color: rgba(255,255,255,.6);
        }
        .feature-pill .pip {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: var(--emerald);
        }

        /* Footer */
        .page-footer {
            font-size: .72rem;
            color: rgba(255,255,255,.2);
            font-weight: 500;
        }

        /* ── Right: visual side ── */
        .visual-side {
            position: relative;
            background: linear-gradient(160deg, #1E1B4B 0%, #0F1629 100%);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Animated grid pattern */
        .grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,102,241,.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,.07) 1px, transparent 1px);
            background-size: 48px 48px;
        }
        .grid-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 70% 60% at 50% 50%, transparent 40%, #0F1629 100%);
        }

        /* Floating cards */
        .cards-scene {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 2rem;
            width: 100%;
            max-width: 380px;
        }

        .scene-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 16px;
            padding: 1.2rem 1.4rem;
            backdrop-filter: blur(8px);
            animation: floatCard 6s ease-in-out infinite;
        }
        .scene-card:nth-child(2) { animation-delay: -2s; }
        .scene-card:nth-child(3) { animation-delay: -4s; }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }

        .card-label {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: rgba(255,255,255,.3);
            margin-bottom: .6rem;
        }
        .card-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-value {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--white);
            letter-spacing: -0.03em;
        }
        .card-badge {
            font-size: .7rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
        }
        .badge-green { background: rgba(16,185,129,.15); color: #34D399; }
        .badge-blue  { background: rgba(99,102,241,.2);  color: var(--indigo-light); }
        .badge-amber { background: rgba(245,158,11,.15); color: #FCD34D; }

        .mini-bar-row {
            display: flex;
            gap: 4px;
            margin-top: .8rem;
        }
        .mini-bar {
            flex: 1;
            height: 4px;
            border-radius: 99px;
            background: rgba(255,255,255,.08);
            overflow: hidden;
            position: relative;
        }
        .mini-bar-fill {
            position: absolute;
            left: 0; top: 0; bottom: 0;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--indigo), var(--indigo-light));
        }

        .student-list { display: flex; flex-direction: column; gap: .55rem; margin-top: .5rem; }
        .student-row {
            display: flex;
            align-items: center;
            gap: .7rem;
        }
        .s-avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .65rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
        }
        .av1 { background: linear-gradient(135deg,#6366F1,#818CF8); }
        .av2 { background: linear-gradient(135deg,#10B981,#34D399); }
        .av3 { background: linear-gradient(135deg,#F59E0B,#FCD34D); }
        .s-name { font-size: .78rem; font-weight: 600; color: rgba(255,255,255,.75); }
        .s-grade { margin-left: auto; font-size: .7rem; font-weight: 700; color: var(--indigo-light); }

        /* Glow orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }
        .orb-1 {
            width: 300px; height: 300px;
            background: rgba(99,102,241,.18);
            top: -80px; right: -80px;
        }
        .orb-2 {
            width: 200px; height: 200px;
            background: rgba(16,185,129,.10);
            bottom: 40px; left: 40px;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- ── LEFT: Content ── --}}
    <div class="content-side">

        {{-- Nav --}}
        <nav class="top-nav">
            <div class="logo">
                <div class="logo-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <span class="logo-name">Edu<span>Manage</span></span>
            </div>

            @if (Route::has('login'))
            <div class="nav-links">
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Sign in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link primary">Get Started</a>
                    @endif
                @endauth
            </div>
            @endif
        </nav>

        {{-- Hero --}}
        <div class="hero">
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                School Management System
            </div>

            <h1 class="hero-title">
                One platform for<br>
                <em>every classroom.</em>
            </h1>

            <p class="hero-desc">
                Manage students, track attendance, monitor results, and handle fee collection — all from a single, beautifully designed dashboard.
            </p>

            <div class="cta-row">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Go to Dashboard
                    </a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            Get Started Free
                        </a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn-secondary">
                            Sign in to your account
                        </a>
                    @endif
                @endauth
            </div>

            <div class="features">
                <span class="feature-pill"><span class="pip"></span> Student Management</span>
                <span class="feature-pill"><span class="pip"></span> Attendance Tracking</span>
                <span class="feature-pill"><span class="pip"></span> Exam Results</span>
                <span class="feature-pill"><span class="pip"></span> Fee Collection</span>
                <span class="feature-pill"><span class="pip"></span> Parent Portal</span>
                <span class="feature-pill"><span class="pip"></span> Class Reports</span>
            </div>
        </div>

        {{-- Footer --}}
        <div class="page-footer">
            v{{ app()->version() }} &nbsp;·&nbsp; {{ config('app.name') }}
        </div>

    </div>

    {{-- ── RIGHT: Visual ── --}}
    <div class="visual-side">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="grid-bg"></div>

        <div class="cards-scene">

            {{-- Card 1: Total Students --}}
            <div class="scene-card">
                <p class="card-label">Total Enrolled</p>
                <div class="card-row">
                    <span class="card-value">1,248</span>
                    <span class="card-badge badge-green">↑ 12%</span>
                </div>
                <div class="mini-bar-row">
                    <div class="mini-bar"><div class="mini-bar-fill" style="width:85%"></div></div>
                    <div class="mini-bar"><div class="mini-bar-fill" style="width:70%"></div></div>
                    <div class="mini-bar"><div class="mini-bar-fill" style="width:90%"></div></div>
                    <div class="mini-bar"><div class="mini-bar-fill" style="width:55%"></div></div>
                    <div class="mini-bar"><div class="mini-bar-fill" style="width:78%"></div></div>
                    <div class="mini-bar"><div class="mini-bar-fill" style="width:65%"></div></div>
                </div>
            </div>

            {{-- Card 2: Recent Students --}}
            <div class="scene-card">
                <p class="card-label">Top Students this Term</p>
                <div class="student-list">
                    <div class="student-row">
                        <div class="s-avatar av1">AK</div>
                        <span class="s-name">Ayesha Khan</span>
                        <span class="s-grade">A+</span>
                    </div>
                    <div class="student-row">
                        <div class="s-avatar av2">MR</div>
                        <span class="s-name">Muhammad Raza</span>
                        <span class="s-grade">A</span>
                    </div>
                    <div class="student-row">
                        <div class="s-avatar av3">SA</div>
                        <span class="s-name">Sara Ahmed</span>
                        <span class="s-grade">A+</span>
                    </div>
                </div>
            </div>

            {{-- Card 3: Fee collection --}}
            <div class="scene-card">
                <p class="card-label">Fee Collection — This Month</p>
                <div class="card-row">
                    <span class="card-value" style="font-size:1.3rem;">Rs. 4,82,000</span>
                    <span class="card-badge badge-amber">Pending: 18</span>
                </div>
                <div class="mini-bar-row" style="margin-top:.7rem;">
                    <div class="mini-bar" style="flex:4"><div class="mini-bar-fill" style="width:100%;background:linear-gradient(90deg,#10B981,#34D399)"></div></div>
                    <div class="mini-bar" style="flex:1"><div class="mini-bar-fill" style="width:100%;background:rgba(245,158,11,.5)"></div></div>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:.4rem;">
                    <span style="font-size:.65rem;color:rgba(255,255,255,.3);">Collected 82%</span>
                    <span style="font-size:.65rem;color:rgba(255,255,255,.3);">Pending 18%</span>
                </div>
            </div>

        </div>
    </div>

</div>
</body>
</html>