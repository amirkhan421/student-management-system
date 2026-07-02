<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .sf-root { font-family: 'Inter', sans-serif; padding: 0%; }
        
        .sf-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden; max-width: 100%;
        }
        .sf-card-header {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            padding: 1.25rem 1.75rem; color: #fff;
            display: flex; align-items: center; gap: .75rem;
        }
        .sf-header-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .sf-header-icon svg { width: 18px; height: 18px; }
        .sf-header-title { font-size: 1rem; font-weight: 800; }
        .sf-header-sub { font-size: .72rem; opacity: .8; margin-top: 2px; }
        
        .sf-card-body { padding: 1.5rem 1.75rem; }
        
        .sf-alert-error {
            display: flex; align-items: center; gap: .6rem;
            padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1rem;
            background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA;
            font-size: .82rem; font-weight: 500;
        }
        
        .sf-grid-3 {
            display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;
        }
        .sf-grid-2 {
            display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
        }
        @media (max-width: 768px) {
            .sf-grid-3, .sf-grid-2 { grid-template-columns: 1fr; }
        }
        
        .sf-field { margin-bottom: .25rem; }
        .sf-label {
            display: block; font-size: .68rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
            color: #64748B; margin-bottom: .3rem;
        }
        .sf-req { color: #EF4444; }
        
        .sf-input, .sf-select {
            width: 100%; padding: .55rem .75rem;
            border: 1.5px solid #E2E8F0; border-radius: 8px;
            font-size: .8rem; font-family: 'Inter', sans-serif;
            background: #F8FAFC; color: #1E293B; font-weight: 500;
            transition: all .18s;
        }
        .sf-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='none' stroke='%2394A3B8' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right .7rem center;
            background-color: #F8FAFC; padding-right: 2rem; appearance: none;
        }
        .sf-input:focus, .sf-select:focus {
            outline: none; border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.08); background: #fff;
        }
        .sf-input::placeholder { color: #CBD5E1; }
        
        .sf-divider {
            display: flex; align-items: center; gap: .5rem;
            margin: 1.25rem 0;
        }
        .sf-divider span {
            font-size: .6rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .1em; color: #CBD5E1; white-space: nowrap;
        }
        .sf-divider::after { content: ''; flex: 1; height: 1px; background: #F1F5F9; }
        
        .sf-footer {
            padding: 1rem 1.75rem; border-top: 1px solid #F1F5F9;
            display: flex; align-items: center; justify-content: space-between;
        }
        @media (max-width: 500px) {
            .sf-footer { flex-direction: column; gap: .75rem; }
            .sf-btn { width: 100%; justify-content: center; }
        }
        
        .sf-btn {
            display: inline-flex; align-items: center; gap: .35rem;
            padding: .55rem 1.1rem; border-radius: 8px;
            font-size: .8rem; font-weight: 600; font-family: 'Inter', sans-serif;
            text-decoration: none; transition: all .18s; cursor: pointer;
        }
        .sf-btn-cancel {
            color: #94A3B8; border: 1.5px solid #E2E8F0; background: #fff;
        }
        .sf-btn-cancel:hover { color: #475569; border-color: #CBD5E1; }
        .sf-btn-submit {
            background: #6366F1; color: #fff; border: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .sf-btn-submit:hover { background: #4F46E5; transform: translateY(-1px); }
        .sf-btn-submit svg { width: 14px; height: 14px; }
    </style>

    <div class="sf-root">
        <div class="sf-card">
            
            <!-- Card Header -->
            <div class="sf-card-header">
                <div class="sf-header-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg>
                </div>
                <div>
                    <div class="sf-header-title">Add New Student</div>
                    <div class="sf-header-sub">Enroll a new student into the system</div>
                </div>
            </div>

            <!-- Form -->
            <div class="sf-card-body">
                @if(session('error'))
                    <div class="sf-alert-error">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" id="student-form">
                    @csrf
                    
                    <div class="sf-divider"><span>Personal Info</span></div>
                    <div class="sf-grid-2">
                        <div class="sf-field">
                            <label class="sf-label">First Name <span class="sf-req">*</span></label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" class="sf-input" placeholder="e.g. Ahmed" required>
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Last Name <span class="sf-req">*</span></label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" class="sf-input" placeholder="e.g. Khan" required>
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Date of Birth</label>
                            <input type="date" name="dob" value="{{ old('dob') }}" class="sf-input">
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Gender</label>
                            <select name="gender" class="sf-select">
                                <option value="">Select</option>
                                <option value="male" {{ old('gender')=='male'?'selected':'' }}>Male</option>
                                <option value="female" {{ old('gender')=='female'?'selected':'' }}>Female</option>
                                <option value="other" {{ old('gender')=='other'?'selected':'' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="sf-divider"><span>Contact & Academic</span></div>
                    <div class="sf-grid-2">
                        <div class="sf-field">
                            <label class="sf-label">Email <span class="sf-req">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" class="sf-input" placeholder="student@example.com" required>
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="sf-input" placeholder="03XX-XXXXXXX">
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Roll No <span class="sf-req">*</span></label>
                            <input type="text" name="roll_no" value="{{ old('roll_no') }}" class="sf-input" placeholder="e.g. 2026-001" required>
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Class</label>
                            <select name="class_id" class="sf-select">
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ old('class_id')==$class->id?'selected':'' }}>{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Admission Date <span class="sf-req">*</span></label>
                            <input type="date" name="admission_date" value="{{ old('admission_date', date('Y-m-d')) }}" class="sf-input" required>
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Status <span class="sf-req">*</span></label>
                            <select name="status" class="sf-select" required>
                                <option value="active" {{ old('status')=='active'?'selected':'' }}>Active</option>
                                <option value="inactive" {{ old('status')=='inactive'?'selected':'' }}>Inactive</option>
                                <option value="graduated" {{ old('status')=='graduated'?'selected':'' }}>Graduated</option>
                            </select>
                        </div>
                    </div>

                    <div class="sf-divider"><span>Additional</span></div>
                    <div class="sf-grid-2">
                        <div class="sf-field">
                            <label class="sf-label">Photo</label>
                            <input type="file" name="photo" class="sf-input" accept="image/*" style="padding:.4rem .75rem;">
                        </div>
                        <div class="sf-field">
                            <label class="sf-label">Address</label>
                            <textarea name="address" rows="2" class="sf-input" placeholder="Enter address...">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="sf-footer">
                <a href="{{ route('students.index') }}" class="sf-btn sf-btn-cancel">Cancel</a>
                <button type="submit" form="student-form" class="sf-btn sf-btn-submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Add Student
                </button>
            </div>
        </div>
    </div>
</x-app-layout>