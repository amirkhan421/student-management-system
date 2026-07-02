<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .se-root { font-family: 'Inter', sans-serif; padding: 0%; }
        
        .se-card {
            background: #fff; border-radius: 16px; width: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .se-card-header {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            padding: 1.5rem 2rem; color: #fff;
            display: flex; align-items: center; gap: 1rem;
        }
        .se-header-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .se-header-icon svg { width: 22px; height: 22px; }
        .se-header-title { font-size: 1.1rem; font-weight: 800; }
        .se-header-sub { font-size: .78rem; opacity: .8; margin-top: 2px; }
        
        .se-card-body { padding: 2rem; }
        
        .se-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media (max-width: 600px) { .se-grid-2 { grid-template-columns: 1fr; } }
        
        .se-field { margin-bottom: .25rem; }
        .se-field-full { grid-column: 1 / -1; }
        .se-label {
            display: block; font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
            color: #64748B; margin-bottom: .35rem;
        }
        .se-req { color: #EF4444; }
        
        .se-input {
            width: 100%; padding: .65rem .85rem;
            border: 1.5px solid #E2E8F0; border-radius: 10px;
            font-size: .85rem; font-family: 'Inter', sans-serif;
            background: #F8FAFC; color: #1E293B; font-weight: 500;
            transition: all .18s;
        }
        .se-input:focus {
            outline: none; border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.08); background: #fff;
        }
        .se-input::placeholder { color: #CBD5E1; }
        textarea.se-input { resize: vertical; min-height: 80px; }
        
        .se-footer {
            padding: 1.25rem 2rem; border-top: 1px solid #F1F5F9;
            display: flex; align-items: center; justify-content: space-between;
        }
        @media (max-width: 500px) {
            .se-footer { flex-direction: column; gap: .75rem; }
            .se-btn { width: 100%; justify-content: center; }
        }
        
        .se-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .65rem 1.3rem; border-radius: 10px;
            font-size: .85rem; font-weight: 600; font-family: 'Inter', sans-serif;
            text-decoration: none; transition: all .18s; cursor: pointer;
        }
        .se-btn-cancel {
            color: #94A3B8; border: 1.5px solid #E2E8F0; background: #fff;
        }
        .se-btn-cancel:hover { color: #475569; border-color: #CBD5E1; }
        .se-btn-submit {
            background: #6366F1; color: #fff; border: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .se-btn-submit:hover { background: #4F46E5; transform: translateY(-1px); }
        .se-btn-submit svg { width: 15px; height: 15px; }
    </style>

    <div class="se-root">
        <div class="se-card">
            
            <div class="se-card-header">
                <div class="se-header-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/></svg>
                </div>
                <div>
                    <div class="se-header-title">Edit Subject</div>
                    <div class="se-header-sub">Update {{ $subject->subject_name }} ({{ $subject->subject_code }})</div>
                </div>
            </div>

            <div class="se-card-body">
                <form method="POST" action="{{ route('subjects.update', $subject) }}" id="subject-form">
                    @csrf @method('PUT')
                    
                    <div class="se-grid-2">
                        <div class="se-field">
                            <label class="se-label">Subject Name <span class="se-req">*</span></label>
                            <input type="text" name="subject_name" value="{{ old('subject_name', $subject->subject_name) }}" class="se-input" required>
                            @error('subject_name')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="se-field">
                            <label class="se-label">Subject Code <span class="se-req">*</span></label>
                            <input type="text" name="subject_code" value="{{ old('subject_code', $subject->subject_code) }}" class="se-input" required>
                            @error('subject_code')<p style="color:#EF4444;font-size:.7rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="se-field se-field-full">
                            <label class="se-label">Description</label>
                            <textarea name="description" rows="3" class="se-input" placeholder="Brief description...">{{ old('description', $subject->description) }}</textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="se-footer">
                <a href="{{ route('subjects.index') }}" class="se-btn se-btn-cancel">Cancel</a>
                <button type="submit" form="subject-form" class="se-btn se-btn-submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    Update Subject
                </button>
            </div>
        </div>
    </div>
</x-app-layout>