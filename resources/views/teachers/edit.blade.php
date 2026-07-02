<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .te-root { font-family: 'Inter', sans-serif; padding: 0%; }
        
        .te-card {
            background: #fff; border-radius: 16px; max-width: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .te-card-header {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            padding: 1.25rem 1.75rem; color: #fff;
            display: flex; align-items: center; gap: .75rem;
        }
        .te-header-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .te-header-icon svg { width: 18px; height: 18px; }
        .te-header-title { font-size: 1rem; font-weight: 800; }
        .te-header-sub { font-size: .72rem; opacity: .8; margin-top: 2px; }
        
        .te-card-body { padding: 1.5rem 1.75rem; }
        
        .te-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 500px) { .te-grid-2 { grid-template-columns: 1fr; } }
        
        .te-field { margin-bottom: .25rem; }
        .te-field-full { grid-column: 1 / -1; }
        .te-label {
            display: block; font-size: .68rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
            color: #64748B; margin-bottom: .3rem;
        }
        .te-req { color: #EF4444; }
        
        .te-input, .te-select {
            width: 100%; padding: .55rem .75rem;
            border: 1.5px solid #E2E8F0; border-radius: 8px;
            font-size: .8rem; font-family: 'Inter', sans-serif;
            background: #F8FAFC; color: #1E293B; font-weight: 500;
            transition: all .18s;
        }
        .te-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='none' stroke='%2394A3B8' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right .7rem center;
            background-color: #F8FAFC; padding-right: 2rem; appearance: none;
        }
        .te-input:focus, .te-select:focus {
            outline: none; border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.08); background: #fff;
        }
        
        .te-divider {
            display: flex; align-items: center; gap: .5rem;
            margin: 1.25rem 0;
        }
        .te-divider span {
            font-size: .6rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .1em; color: #CBD5E1; white-space: nowrap;
        }
        .te-divider::after { content: ''; flex: 1; height: 1px; background: #F1F5F9; }
        
        .te-footer {
            padding: 1rem 1.75rem; border-top: 1px solid #F1F5F9;
            display: flex; align-items: center; justify-content: space-between;
        }
        @media (max-width: 500px) {
            .te-footer { flex-direction: column; gap: .75rem; }
            .te-btn { width: 100%; justify-content: center; }
        }
        
        .te-btn {
            display: inline-flex; align-items: center; gap: .35rem;
            padding: .55rem 1.1rem; border-radius: 8px;
            font-size: .8rem; font-weight: 600; font-family: 'Inter', sans-serif;
            text-decoration: none; transition: all .18s; cursor: pointer;
        }
        .te-btn-cancel {
            color: #94A3B8; border: 1.5px solid #E2E8F0; background: #fff;
        }
        .te-btn-cancel:hover { color: #475569; border-color: #CBD5E1; }
        .te-btn-submit {
            background: #6366F1; color: #fff; border: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .te-btn-submit:hover { background: #4F46E5; transform: translateY(-1px); }
        .te-btn-submit svg { width: 14px; height: 14px; }
    </style>

    <div class="te-root">
        <div class="te-card">
            
            <div class="te-card-header">
                <div class="te-header-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M5 21v-2a4 4 0 014-4h6a4 4 0 014 4v2"/></svg>
                </div>
                <div>
                    <div class="te-header-title">Edit Teacher</div>
                    <div class="te-header-sub">Update {{ $teacher->name }}'s profile</div>
                </div>
            </div>

            <div class="te-card-body">
                <form method="POST" action="{{ route('teachers.update', $teacher) }}" id="teacher-form">
                    @csrf @method('PUT')
                    
                    <div class="te-grid-2">
                        <div class="te-field">
                            <label class="te-label">Full Name <span class="te-req">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="te-input" required>
                        </div>
                        <div class="te-field">
                            <label class="te-label">Email <span class="te-req">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="te-input" required>
                        </div>
                        <div class="te-field">
                            <label class="te-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $teacher->phone) }}" class="te-input" placeholder="03XX-XXXXXXX">
                        </div>
                        <div class="te-field">
                            <label class="te-label">Status</label>
                            <select name="status" class="te-select">
                                <option value="active" {{ $teacher->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $teacher->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="te-divider"><span>Change Password (optional)</span></div>
                    
                    <div class="te-grid-2">
                        <div class="te-field">
                            <label class="te-label">New Password</label>
                            <input type="password" name="password" class="te-input" placeholder="Leave blank to keep current">
                        </div>
                        <div class="te-field">
                            <label class="te-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="te-input" placeholder="Re-enter password">
                        </div>
                    </div>
                </form>
            </div>

            <div class="te-footer">
                <a href="{{ route('teachers.index') }}" class="te-btn te-btn-cancel">Cancel</a>
                <button type="submit" form="teacher-form" class="te-btn te-btn-submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Update Teacher
                </button>
            </div>
        </div>
    </div>
</x-app-layout>