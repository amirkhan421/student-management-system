<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Student MS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #F0F2FA;
            overflow-x: hidden;
        }

        /* ─────────────────────────────────────────
           SIDEBAR
        ───────────────────────────────────────── */
        .sidebar {
            position: fixed;
            left: 0; top: 0; bottom: 0;
            width: 68px;
            background: #0F1629;
            z-index: 100;
            transition: width .28s cubic-bezier(.4,0,.2,1);
            overflow: hidden;
            white-space: nowrap;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,.04);
        }
        .sidebar.expanded { width: 248px; }

        /* Logo */
        .sidebar-logo {
            height: 62px;
            padding: 0 1rem;
            display: flex;
            align-items: center;
            gap: .8rem;
            flex-shrink: 0;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .logo-mark {
            width: 36px; height: 36px; min-width: 36px;
            background: linear-gradient(135deg, #6366F1, #818CF8);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 12px rgba(99,102,241,.4);
        }
        .logo-mark svg { width: 18px; height: 18px; color: #fff; }
        .logo-text { opacity: 0; transition: opacity .2s .05s; }
        .sidebar.expanded .logo-text { opacity: 1; }
        .logo-name { font-size: .88rem; font-weight: 800; color: #fff; letter-spacing: -.01em; line-height: 1.1; }
        .logo-sub  { font-size: .58rem; font-weight: 500; color: rgba(255,255,255,.35); letter-spacing: .04em; text-transform: uppercase; }

        /* Nav scroll area */
        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: .6rem .6rem 1rem;
            scrollbar-width: none;
        }
        .sidebar-scroll::-webkit-scrollbar { display: none; }

        /* Section label */
        .nav-section {
            font-size: .56rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: rgba(255,255,255,.2);
            padding: .8rem .5rem .3rem;
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transition: opacity .2s, max-height .2s;
        }
        .sidebar.expanded .nav-section { max-height: 30px; opacity: 1; }

        /* Nav link */
        .nav-link {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .6rem .65rem;
            border-radius: 10px;
            color: rgba(255,255,255,.5);
            text-decoration: none;
            font-size: .8rem;
            font-weight: 500;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
            position: relative;
        }
        .nav-link:hover {
            background: rgba(255,255,255,.07);
            color: rgba(255,255,255,.9);
        }
        .nav-link.active {
            background: rgba(99,102,241,.18);
            color: #A5B4FC;
            font-weight: 600;
        }
        .nav-link.active .nav-icon { color: #6366F1; }

        .nav-icon {
            width: 22px; height: 22px;
            flex-shrink: 0;
            transition: color .15s;
        }
        .nav-icon svg { width: 100%; height: 100%; }

        .nav-label {
            opacity: 0;
            transition: opacity .18s;
            white-space: nowrap;
        }
        .sidebar.expanded .nav-label { opacity: 1; }

        /* Active left pill */
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: -6px; top: 50%; transform: translateY(-50%);
            width: 3px; height: 18px;
            background: #6366F1;
            border-radius: 0 3px 3px 0;
        }

        /* Tooltip on collapsed */
        .sidebar:not(.expanded) .nav-link:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 56px; top: 50%; transform: translateY(-50%);
            background: #1E1B4B;
            color: #fff;
            font-size: .73rem; font-weight: 600;
            padding: .35rem .75rem;
            border-radius: 7px;
            white-space: nowrap;
            z-index: 300;
            box-shadow: 0 4px 12px rgba(0,0,0,.25);
            pointer-events: none;
        }

        /* Sidebar footer */
        .sidebar-footer {
            padding: .75rem;
            border-top: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }
        .sidebar-footer-inner {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .5rem .5rem;
            border-radius: 10px;
            cursor: default;
        }
        .sidebar-footer-avatar {
            width: 30px; height: 30px; min-width: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; font-size: .68rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar-footer-info { opacity: 0; transition: opacity .2s; overflow: hidden; }
        .sidebar.expanded .sidebar-footer-info { opacity: 1; }
        .footer-name  { font-size: .78rem; font-weight: 600; color: rgba(255,255,255,.8); }
        .footer-role  { font-size: .62rem; font-weight: 500; color: rgba(255,255,255,.35); text-transform: capitalize; }

        /* Overlay mobile */
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.5);
            backdrop-filter: blur(3px);
            z-index: 99;
        }
        .sidebar-overlay.show { display: block; }

        /* ─────────────────────────────────────────
           MAIN CONTENT
        ───────────────────────────────────────── */
        .main-wrap {
            margin-left: 68px;
            transition: margin-left .28s cubic-bezier(.4,0,.2,1);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sidebar.expanded ~ .main-wrap { margin-left: 248px; }

        /* Top bar */
        .topbar {
            background: #fff;
            height: 62px;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #E8EDF5;
            position: sticky; top: 0;
            z-index: 50;
            flex-shrink: 0;
        }

        .topbar-left { display: flex; align-items: center; gap: 1rem; }

        .hamburger {
            background: none; border: none; cursor: pointer;
            color: #94A3B8; padding: .45rem;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            transition: background .15s, color .15s;
        }
        .hamburger:hover { background: #F0F2FA; color: #1E1B4B; }
        .hamburger svg { width: 20px; height: 20px; }

        /* Breadcrumb / page title in topbar */
        .topbar-title {
            font-size: .82rem;
            font-weight: 600;
            color: #64748B;
        }

        .topbar-right { display: flex; align-items: center; gap: .6rem; }

        /* Bell */
        .bell-btn {
            position: relative;
            width: 36px; height: 36px;
            border-radius: 9px;
            background: none; border: none; cursor: pointer;
            color: #94A3B8;
            display: flex; align-items: center; justify-content: center;
            transition: background .15s, color .15s;
            text-decoration: none;
        }
        .bell-btn:hover { background: #F0F2FA; color: #1E1B4B; }
        .bell-btn svg { width: 18px; height: 18px; }
        .bell-badge {
            position: absolute;
            top: 4px; right: 4px;
            width: 14px; height: 14px;
            background: #EF4444;
            color: #fff;
            font-size: .55rem; font-weight: 700;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid #fff;
        }

        /* User chip */
        .user-chip {
            display: flex; align-items: center; gap: .55rem;
            padding: .3rem .5rem .3rem .35rem;
            border-radius: 10px;
            background: none; border: none; cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background .15s;
        }
        .user-chip:hover { background: #F0F2FA; }
        .user-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366F1, #818CF8);
            color: #fff; font-size: .67rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .user-name { font-size: .8rem; font-weight: 600; color: #334155; }
        .user-chip svg { width: 12px; height: 12px; color: #94A3B8; }

        /* Dropdown */
        .user-dropdown-wrap { position: relative; }
        .user-dropdown {
            position: absolute; right: 0; top: calc(100% + 8px);
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,.05), 0 10px 30px rgba(0,0,0,.12);
            border: 1px solid #F1F5F9;
            min-width: 190px;
            overflow: hidden;
            z-index: 200;
        }
        .dropdown-header {
            padding: .85rem 1rem;
            border-bottom: 1px solid #F1F5F9;
        }
        .dropdown-username { font-size: .8rem; font-weight: 700; color: #1E293B; }
        .dropdown-role     { font-size: .68rem; color: #94A3B8; font-weight: 500; text-transform: capitalize; margin-top: 1px; }

        .dropdown-item {
            display: flex; align-items: center; gap: .6rem;
            padding: .65rem 1rem;
            color: #475569; text-decoration: none;
            font-size: .8rem; font-weight: 500;
            transition: background .12s;
            border: none; background: none; cursor: pointer;
            width: 100%; font-family: 'Inter', sans-serif;
            text-align: left;
        }
        .dropdown-item:hover { background: #F8FAFC; }
        .dropdown-item svg { width: 15px; height: 15px; color: #94A3B8; flex-shrink: 0; }
        .dropdown-item.danger { color: #E11D48; border-top: 1px solid #F1F5F9; }
        .dropdown-item.danger svg { color: #FDA4AF; }
        .dropdown-item.danger:hover { background: #FFF1F2; }

        /* Page header strip */
        .page-header-strip {
            background: #fff;
            padding: .85rem 1.5rem;
            border-bottom: 1px solid #E8EDF5;
        }

        /* Page content */
        .page-content {
            flex: 1;
            padding: 1.5rem;
        }

        /* ─────────────────────────────────────────
           MOBILE
        ───────────────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 248px;
                transition: transform .28s cubic-bezier(.4,0,.2,1);
            }
            .sidebar.mobile-open { transform: translateX(0); }
            .sidebar .nav-label,
            .sidebar .nav-section,
            .sidebar .logo-text,
            .sidebar .sidebar-footer-info { opacity: 1; max-height: 30px; }
            .main-wrap { margin-left: 0 !important; }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ── Sidebar ── -->
    <aside class="sidebar" id="sidebar"
           onmouseenter="expandSidebar()"
           onmouseleave="collapseSidebar()">

        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="logo-mark">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div class="logo-text">
                <div class="logo-name">EduManage</div>
                <div class="logo-sub">School Management</div>
            </div>
        </div>

        <!-- Nav -->
        <div class="sidebar-scroll">
            @if(auth()->user()->role === 'admin')

            <div class="nav-section">Main</div>
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               data-tooltip="Dashboard">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>
                <span class="nav-label">Dashboard</span>
            </a>

            <div class="nav-section">Academic</div>
            <a href="{{ route('classes.index') }}"
               class="nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}"
               data-tooltip="Classes">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"/><path d="M3 21h18"/><path d="M9 7h1m0 4h1"/></svg></span>
                <span class="nav-label">Classes</span>
            </a>
            <a href="{{ route('students.index') }}"
               class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
               data-tooltip="Students">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                <span class="nav-label">Students</span>
            </a>
            <a href="{{ route('teachers.index') }}"
               class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}"
               data-tooltip="Teachers">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M5 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2"/></svg></span>
                <span class="nav-label">Teachers</span>
            </a>
            <a href="{{ route('subjects.index') }}"
               class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}"
               data-tooltip="Subjects">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
                <span class="nav-label">Subjects</span>
            </a>

            <div class="nav-section">Operations</div>
            <a href="{{ route('attendance.index') }}"
               class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}"
               data-tooltip="Attendance">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                <span class="nav-label">Attendance</span>
            </a>
            <a href="{{ route('results.index') }}"
               class="nav-link {{ request()->routeIs('results.*') ? 'active' : '' }}"
               data-tooltip="Results">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>
                <span class="nav-label">Results</span>
            </a>
            <a href="{{ route('fees.index') }}"
               class="nav-link {{ request()->routeIs('fees.*') ? 'active' : '' }}"
               data-tooltip="Fees">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg></span>
                <span class="nav-label">Fees</span>
            </a>
            <a href="{{ route('timetables.index') }}"
               class="nav-link {{ request()->routeIs('timetables.*') ? 'active' : '' }}"
               data-tooltip="Timetable">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                <span class="nav-label">Timetable</span>
            </a>

            <div class="nav-section">Admin</div>
            <a href="{{ route('admissions.admin') }}"
               class="nav-link {{ request()->routeIs('admissions.*') ? 'active' : '' }}"
               data-tooltip="Admissions">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span>
                <span class="nav-label">Admissions</span>
            </a>
            <a href="{{ route('parents.index') }}"
               class="nav-link {{ request()->routeIs('parents.*') ? 'active' : '' }}"
               data-tooltip="Parents">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                <span class="nav-label">Parents</span>
            </a>
            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               data-tooltip="Reports">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
                <span class="nav-label">Reports</span>
            </a>
            @endif

            @if(auth()->user()->role === 'parent')
            <a href="{{ route('parent.dashboard') }}"
               class="nav-link {{ request()->routeIs('parent.*') ? 'active' : '' }}"
               data-tooltip="My Child">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span>
                <span class="nav-label">My Child</span>
            </a>
            @endif

            @if(auth()->user()->role === 'student')
            <a href="{{ route('student.dashboard') }}"
               class="nav-link {{ request()->routeIs('student.*') ? 'active' : '' }}"
               data-tooltip="My Dashboard">
                <span class="nav-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>
                <span class="nav-label">My Dashboard</span>
            </a>
            @endif
        </div>

        <!-- Footer -->
        <div class="sidebar-footer">
            <div class="sidebar-footer-inner">
                <div class="sidebar-footer-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div class="sidebar-footer-info">
                    <div class="footer-name">{{ Auth::user()->name }}</div>
                    <div class="footer-role">{{ Auth::user()->role }}</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ── Main Wrap ── -->
    <div class="main-wrap" id="mainContent">

        <!-- Top Bar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="hamburger" onclick="toggleMobileSidebar()">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>

            <div class="topbar-right">
                <!-- Bell -->
                <a href="{{ route('notifications.index') }}" class="bell-btn">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="bell-badge" id="unread-badge" style="display:none;">0</span>
                </a>

                <!-- User -->
                <div class="user-dropdown-wrap">
                    <button class="user-chip" onclick="document.getElementById('userDropdown').classList.toggle('hidden')">
                        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>

                    <div id="userDropdown" class="user-dropdown hidden">
                        <div class="dropdown-header">
                            <div class="dropdown-username">{{ Auth::user()->name }}</div>
                            <div class="dropdown-role">{{ Auth::user()->role }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Profile
                        </a>
                        <a href="{{ route('notifications.index') }}" class="dropdown-item">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                            Notifications
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page header slot -->
        @isset($header)
        <div class="page-header-strip">
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem;">
                {!! $header !!}
            </div>
        </div>
        @endisset

        <!-- Slot content -->
        <div class="page-content">
            {{ $slot }}
        </div>

    </div>

    <script>
        var sidebar   = document.getElementById('sidebar');
        var overlay   = document.getElementById('sidebarOverlay');
        var isLocked  = false;
        var collapseTimer;

        function expandSidebar() {
            clearTimeout(collapseTimer);
            if (!isLocked && window.innerWidth > 768) sidebar.classList.add('expanded');
        }
        function collapseSidebar() {
            if (!isLocked && window.innerWidth > 768) {
                collapseTimer = setTimeout(() => sidebar.classList.remove('expanded'), 180);
            }
        }
        function toggleMobileSidebar() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
                overlay.classList.toggle('show');
            } else {
                isLocked = !isLocked;
                isLocked ? sidebar.classList.add('expanded') : sidebar.classList.remove('expanded');
            }
        }
        function closeSidebar() {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('show');
        }

        // Close dropdown on outside click
        document.addEventListener('click', function(e) {
            var dd = document.getElementById('userDropdown');
            if (!dd.classList.contains('hidden') && !e.target.closest('.user-dropdown-wrap')) {
                dd.classList.add('hidden');
            }
        });

        // Notification badge
        function updateUnreadCount() {
            fetch('{{ route("notifications.count") }}')
                .then(r => r.json())
                .then(data => {
                    var badge = document.getElementById('unread-badge');
                    if (data.count > 0) {
                        badge.textContent = data.count > 9 ? '9+' : data.count;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }).catch(() => {});
        }
        updateUnreadCount();
        setInterval(updateUnreadCount, 30000);
    </script>
</body>
</html>