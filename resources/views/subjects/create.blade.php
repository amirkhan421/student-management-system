<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .sc-root { font-family: 'Inter', sans-serif; padding: 0%; }
        
        .sc-card {
            background: #fff; border-radius: 16px; width: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .sc-card-header {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            padding: 1.5rem 2rem; color: #fff;
            display: flex; align-items: center; gap: 1rem;
        }
        .sc-header-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .sc-header-icon svg { width: 22px; height: 22px; }
        .sc-header-title { font-size: 1.1rem; font-weight: 800; }
        .sc-header-sub { font-size: .78rem; opacity: .8; margin-top: 2px; }
        
        .sc-card-body { padding: 2rem; }
        
        .sc-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media (max-width: 600px) { .sc-grid-2 { grid-template-columns: 1fr; } }
        
        .sc-field { margin-bottom: .25rem; }
        .sc-field-full { grid-column: 1 / -1; }
        .sc-label {
            display: block; font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
            color: #64748B; margin-bottom: .35rem;
        }
        .sc-req { color: #EF4444; }
        
        .sc-input {
            width: 100%; padding: .65rem .85rem;
            border: 1.5px solid #E2E8F0; border-radius: 10px;
            font-size: .85rem; font-family: 'Inter', sans-serif;
            background: #F8FAFC; color: #1E293B; font-weight: 500;
            transition: all .18s;
        }
        .sc-input:focus {
            outline: none; border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.08); background: #fff;
        }
        .sc-input::placeholder { color: #CBD5E1; }
        textarea.sc-input { resize: vertical; min-height: 80px; }
        
        .sc-footer {
            padding: 1.25rem 2rem; border-top: 1px solid #F1F5F9;
            display: flex; align-items: center; justify-content: space-between;
        }
        @media (max-width: 500px) {
            .sc-footer { flex-direction: column; gap: .75rem; }
            .sc-btn { width: 100%; justify-content: center; }
        }
        
        .sc-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .65rem 1.3rem; border-radius: 10px;
            font-size: .85rem; font-weight: 600; font-family: 'Inter', sans-serif;
            text-decoration: none; transition: all .18s; cursor: pointer;
        }
        .sc-btn-cancel {
            color: #94A3B8; border: 1.5px solid #E2E8F0; background: #fff;
        }
        .sc-btn-cancel:hover { color: #475569; border-color: #CBD5E1; }
        .sc-btn-submit {
            background: #6366F1; color: #fff; border: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .sc-btn-submit:hover { background: #4F46E5; transform: translateY(-1px); }
        .sc-btn-submit svg { width: 15px; height: 15px; }
    </style>

    <div class="sc-root">
        <div class="sc-card">
            
            <div class="sc-card-header">
                <div class="sc-header-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <div class="sc-header-title">Add New Subject</div>
                    <div class="sc-header-sub">Create a new curriculum subject</div>
                </div>
            </div>

            <div class="sc-card-body">
                <form method="POST" action="{{ route('subjects.store') }}" id="subject-form">
                    @csrf
                    
                    <div class="sc-grid-2">
                        <div class="sc-field">
                            <label class="sc-label">Subject Name <span class="sc-req">*</span></label>
                            <input type="text" name="subject_name" value="{{ old('subject_name') }}" class="sc-input" placeholder="e.g. Mathematics" required>
                            @error('subject_name')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="sc-field">
                            <label class="sc-label">Subject Code <span class="sc-req">*</span></label>
                            <input type="text" name="subject_code" value="{{ old('subject_code') }}" class="sc-input" placeholder="e.g. MATH101" required>
                            @error('subject_code')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="sc-field sc-field-full">
                            <label class="sc-label">Description</label>
                            <textarea name="description" rows="3" class="sc-input" placeholder="Brief description of the subject...">{{ old('description') }}</textarea>
                            @error('description')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </form>
            </div>

            <div class="sc-footer">
                <a href="{{ route('subjects.index') }}" class="sc-btn sc-btn-cancel">Cancel</a>
                <button type="submit" form="subject-form" class="sc-btn sc-btn-submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Save Subject
                </button>
            </div>
        </div>
    </div>
</x-app-layout>