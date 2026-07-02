<x-guest-layout>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        .login-wrap * { box-sizing: border-box; }

        .login-wrap {
            font-family: 'Inter', sans-serif;
        }

        /* ── Header ── */
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px; height: 52px;
            background: linear-gradient(135deg, #6366F1, #818CF8);
            border-radius: 14px;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 24px rgba(99,102,241,.35);
        }
        .login-logo svg { width: 24px; height: 24px; color: #fff; }
        .login-title {
            font-size: 1.45rem;
            font-weight: 800;
            color: #1E1B4B;
            letter-spacing: -0.03em;
            margin-bottom: .3rem;
        }
        .login-subtitle {
            font-size: .8rem;
            color: #94A3B8;
            font-weight: 500;
        }

        /* ── Session status override ── */
        .login-wrap .mb-4 {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
            border-radius: 10px;
            padding: .7rem 1rem;
            font-size: .8rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }

        /* ── Field labels override ── */
        .login-wrap label {
            display: block;
            font-size: .7rem !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #64748B !important;
            margin-bottom: .4rem;
        }

        /* ── Input wrapper ── */
        .input-icon-wrap {
            position: relative;
        }
        .input-icon-wrap .input-icon {
            position: absolute;
            left: .85rem;
            top: 50%; transform: translateY(-50%);
            color: #CBD5E1;
            pointer-events: none;
            display: flex;
        }
        .input-icon-wrap .input-icon svg { width: 15px; height: 15px; }

        /* Override x-text-input styles */
        .login-wrap input[type="email"],
        .login-wrap input[type="password"] {
            width: 100% !important;
            background: #F8FAFC !important;
            border: 1.5px solid #E2E8F0 !important;
            border-radius: 10px !important;
            padding: .78rem 1rem .78rem 2.55rem !important;
            font-size: .85rem !important;
            font-family: 'Inter', sans-serif !important;
            font-weight: 500 !important;
            color: #1E293B !important;
            outline: none !important;
            box-shadow: none !important;
            transition: border-color .2s, box-shadow .2s, background .2s !important;
        }
        .login-wrap input[type="email"]::placeholder,
        .login-wrap input[type="password"]::placeholder { color: #CBD5E1 !important; }
        .login-wrap input[type="email"]:focus,
        .login-wrap input[type="password"]:focus {
            border-color: #6366F1 !important;
            background: #FAFBFF !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12) !important;
        }

        /* ── Divider between fields ── */
        .field-gap { margin-top: 1rem; }

        /* ── Error messages ── */
        .login-wrap .mt-2 {
            margin-top: .35rem !important;
            font-size: .73rem !important;
            color: #E11D48 !important;
            font-weight: 500 !important;
        }

        /* ── Remember + Forgot row ── */
        .bottom-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.1rem;
        }
        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            cursor: pointer;
        }
        .login-wrap input[type="checkbox"] {
            width: 15px !important;
            height: 15px !important;
            border-radius: 4px !important;
            border: 1.5px solid #CBD5E1 !important;
            accent-color: #6366F1 !important;
            padding: 0 !important;
            background: #F8FAFC !important;
            cursor: pointer;
            box-shadow: none !important;
        }
        .remember-label span {
            font-size: .78rem !important;
            color: #64748B !important;
            font-weight: 500 !important;
            text-transform: none !important;
            letter-spacing: normal !important;
        }
        .forgot-link {
            font-size: .78rem;
            font-weight: 600;
            color: #6366F1;
            text-decoration: none;
            transition: color .2s;
        }
        .forgot-link:hover { color: #4F46E5; }

        /* ── Submit button override ── */
        .login-wrap button[type="submit"],
        .login-wrap .login-submit {
            width: 100%;
            margin-top: 1.4rem;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: .5rem !important;
            background: linear-gradient(135deg, #6366F1, #4F46E5) !important;
            color: #fff !important;
            font-family: 'Inter', sans-serif !important;
            font-size: .88rem !important;
            font-weight: 700 !important;
            border: none !important;
            border-radius: 10px !important;
            padding: .88rem 1rem !important;
            cursor: pointer !important;
            transition: opacity .2s, transform .15s, box-shadow .2s !important;
            box-shadow: 0 4px 20px rgba(99,102,241,.35) !important;
            letter-spacing: -.01em !important;
            margin-left: 0 !important;
        }
        .login-wrap button[type="submit"]:hover {
            opacity: .92 !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 8px 28px rgba(99,102,241,.45) !important;
        }
        .login-wrap button[type="submit"]:active { transform: translateY(0) !important; }

        /* ── Divider line ── */
        .login-divider {
            display: flex; align-items: center; gap: .75rem;
            margin: 1.5rem 0 1.2rem;
        }
        .login-divider::before,
        .login-divider::after {
            content: ''; flex: 1;
            height: 1px; background: #F1F5F9;
        }
        .login-divider span {
            font-size: .68rem; font-weight: 600;
            color: #CBD5E1; text-transform: uppercase; letter-spacing: .08em;
        }

        /* ── Register link ── */
        .register-row {
            text-align: center;
            font-size: .78rem;
            color: #94A3B8;
            font-weight: 500;
        }
        .register-row a {
            color: #6366F1;
            font-weight: 700;
            text-decoration: none;
        }
        .register-row a:hover { color: #4F46E5; }

        /* ── Trust badges ── */
        .trust-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.2rem;
            margin-top: 1.5rem;
            padding-top: 1.2rem;
            border-top: 1px solid #F1F5F9;
        }
        .trust-item {
            display: flex; align-items: center; gap: .3rem;
            font-size: .67rem; font-weight: 600;
            color: #CBD5E1; text-transform: uppercase; letter-spacing: .06em;
        }
        .trust-item svg { width: 11px; height: 11px; color: #10B981; }
    </style>

    <div class="login-wrap">

        {{-- ── Header ── --}}
        <div class="login-header">
            <div class="login-logo">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <h1 class="login-title">Welcome back</h1>
            <p class="login-subtitle">Sign in to your EduManage account</p>
        </div>

        {{-- Session Status --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <div class="input-icon-wrap">
                    <span class="input-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" placeholder="you@school.edu" required autofocus autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div class="field-gap">
                <x-input-label for="password" :value="__('Password')" />
                <div class="input-icon-wrap">
                    <span class="input-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" placeholder="••••••••" required autocomplete="current-password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Remember + Forgot ── --}}
            <div class="bottom-row">
                <label class="remember-label" for="remember_me">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            {{-- Submit --}}
            <x-primary-button class="login-submit">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
                {{ __('Sign In') }}
            </x-primary-button>

        </form>

        {{-- Register link --}}
        @if (Route::has('register'))
            <div class="login-divider"><span>or</span></div>
            <div class="register-row">
                Don't have an account? <a href="{{ route('register') }}">Create one</a>
            </div>
        @endif

        {{-- Trust badges --}}
        <div class="trust-row">
            <span class="trust-item">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Secure Login
            </span>
            <span class="trust-item">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Encrypted
            </span>
            <span class="trust-item">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Private
            </span>
        </div>

    </div>

</x-guest-layout>