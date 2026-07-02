<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .tc-root { font-family: 'Inter', sans-serif; padding: 0%; }
        
        .tc-card {
            background: #fff; border-radius: 16px; width: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .tc-card-header {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            padding: 1.5rem 2rem; color: #fff;
            display: flex; align-items: center; gap: 1rem;
        }
        .tc-header-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .tc-header-icon svg { width: 22px; height: 22px; }
        .tc-header-title { font-size: 1.1rem; font-weight: 800; }
        .tc-header-sub { font-size: .78rem; opacity: .8; margin-top: 2px; }
        
        .tc-card-body { padding: 2rem; }
        
        .tc-alert-error {
            display: flex; align-items: center; gap: .5rem;
            padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1.25rem;
            background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA;
            font-size: .82rem; font-weight: 500;
        }
        
        .tc-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media (max-width: 600px) { .tc-grid-2 { grid-template-columns: 1fr; } }
        
        .tc-field { margin-bottom: .25rem; }
        .tc-label {
            display: block; font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
            color: #64748B; margin-bottom: .35rem;
        }
        .tc-req { color: #EF4444; }
        
        .tc-input {
            width: 100%; padding: .65rem .85rem;
            border: 1.5px solid #E2E8F0; border-radius: 10px;
            font-size: .85rem; font-family: 'Inter', sans-serif;
            background: #F8FAFC; color: #1E293B; font-weight: 500;
            transition: all .18s;
        }
        .tc-input:focus {
            outline: none; border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.08); background: #fff;
        }
        .tc-input::placeholder { color: #CBD5E1; }
        
        .tc-divider {
            display: flex; align-items: center; gap: .6rem;
            margin: 1.5rem 0;
        }
        .tc-divider span {
            font-size: .65rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .1em; color: #CBD5E1; white-space: nowrap;
        }
        .tc-divider::after { content: ''; flex: 1; height: 1px; background: #E2E8F0; }
        
        .tc-footer {
            padding: 1.25rem 2rem; border-top: 1px solid #F1F5F9;
            display: flex; align-items: center; justify-content: space-between;
        }
        @media (max-width: 500px) {
            .tc-footer { flex-direction: column; gap: .75rem; }
            .tc-btn { width: 100%; justify-content: center; }
        }
        
        .tc-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .65rem 1.3rem; border-radius: 10px;
            font-size: .85rem; font-weight: 600; font-family: 'Inter', sans-serif;
            text-decoration: none; transition: all .18s; cursor: pointer;
        }
        .tc-btn-cancel {
            color: #94A3B8; border: 1.5px solid #E2E8F0; background: #fff;
        }
        .tc-btn-cancel:hover { color: #475569; border-color: #CBD5E1; }
        .tc-btn-submit {
            background: #6366F1; color: #fff; border: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .tc-btn-submit:hover { background: #4F46E5; transform: translateY(-1px); }
        .tc-btn-submit svg { width: 15px; height: 15px; }
    </style>

    <div class="tc-root">
        <div class="tc-card">
            
            <div class="tc-card-header">
                <div class="tc-header-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
                </div>
                <div>
                    <div class="tc-header-title">Add New Teacher</div>
                    <div class="tc-header-sub">Create a teacher account for the system</div>
                </div>
            </div>

            <div class="tc-card-body">
                @if ($errors->any())
                    <div class="tc-alert-error">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>Please fix the errors below</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('teachers.store') }}" id="teacher-form">
                    @csrf
                    
                    <div class="tc-divider"><span>Personal Info</span></div>
                    <div class="tc-grid-2">
                        <div class="tc-field">
                            <label class="tc-label">Full Name <span class="tc-req">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="tc-input" placeholder="e.g. Ahmed Khan" required>
                            @error('name')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="tc-field">
                            <label class="tc-label">Email <span class="tc-req">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" class="tc-input" placeholder="teacher@school.com" required>
                            @error('email')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="tc-field">
                            <label class="tc-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="tc-input" placeholder="03XX-XXXXXXX">
                            @error('phone')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="tc-divider"><span>Security</span></div>
                    <div class="tc-grid-2">
                        <div class="tc-field">
                            <label class="tc-label">Password <span class="tc-req">*</span></label>
                            <input type="password" name="password" class="tc-input" placeholder="Minimum 8 characters" required>
                            @error('password')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="tc-field">
                            <label class="tc-label">Confirm Password <span class="tc-req">*</span></label>
                            <input type="password" name="password_confirmation" class="tc-input" placeholder="Re-enter password" required>
                        </div>
                    </div>
                </form>
            </div>

            <div class="tc-footer">
                <a href="{{ route('teachers.index') }}" class="tc-btn tc-btn-cancel">Cancel</a>
                <button type="submit" form="teacher-form" class="tc-btn tc-btn-submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Add Teacher
                </button>
            </div>
        </div>
    </div>
</x-app-layout>