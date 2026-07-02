<x-app-layout>
   
   <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    .pg-root {
        font-family: 'Inter', sans-serif;
        background: #F1F5F9;
        padding: 1 rem;
    }

    .pg-wrap {
        max-width: 100%;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 1.5rem;
        align-items: start;
    }
    @media (max-width: 900px) {
        .pg-wrap { grid-template-columns: 1fr; }
        .pg-aside { order: -1; }
    }

    .main-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
        overflow: hidden;
    }

    .main-card-header {
        background: linear-gradient(135deg, #1E1B4B 0%, #3730A3 60%, #6366F1 100%);
        padding: 1.5rem 1.75rem;
        position: relative;
        overflow: hidden;
    }
    .main-card-header::before {
        content: '';
        position: absolute; top: -40px; right: -40px;
        width: 130px; height: 130px; border-radius: 50%;
        background: rgba(255,255,255,.05);
    }
    .main-card-header::after {
        content: '';
        position: absolute; bottom: -50px; right: 60px;
        width: 100px; height: 100px; border-radius: 50%;
        background: rgba(255,255,255,.04);
    }
    .header-inner { position: relative; z-index: 1; display: flex; align-items: center; gap: .75rem; }
    .header-icon {
        width: 40px; height: 40px; border-radius: 10px;
        background: rgba(255,255,255,.15);
        border: 1.5px solid rgba(255,255,255,.25);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .header-icon svg { width: 18px; height: 18px; color: #fff; }
    .header-title { font-size: .95rem; font-weight: 800; color: #fff; letter-spacing: -.02em; }
    .header-sub { font-size: .72rem; color: rgba(255,255,255,.6); font-weight: 400; margin-top: 2px; }

    .card-body { padding: 1.5rem 1.75rem; }

    .section-sep {
        display: flex; align-items: center; gap: .6rem;
        margin: 1.4rem 0 1rem;
    }
    .section-sep:first-child { margin-top: 0; }
    .section-sep span {
        font-size: .6rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .1em; color: #CBD5E1;
        white-space: nowrap;
    }
    .section-sep::after {
        content: ''; flex: 1; height: 1px; background: #F1F5F9;
    }

    .f-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .85rem 1rem;
    }
    @media (max-width: 560px) { .f-grid { grid-template-columns: 1fr; } }

    .f-label {
        display: block;
        font-size: .65rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .07em;
        color: #64748B; margin-bottom: .35rem;
    }
    .f-req { color: #6366F1; }

    .f-input, .f-select {
        width: 100%;
        background: #F8FAFC;
        border: 1.5px solid #E2E8F0;
        border-radius: 8px;
        padding: .65rem .85rem;
        font-size: .82rem;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        color: #1E293B;
        outline: none;
        appearance: none; -webkit-appearance: none;
        transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .f-select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' fill='none' stroke='%2394A3B8' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right .85rem center;
        background-color: #F8FAFC;
        padding-right: 2.2rem;
    }
    .f-input::placeholder { color: #CBD5E1; }
    .f-input:focus, .f-select:focus {
        border-color: #6366F1;
        background: #FAFBFF;
        box-shadow: 0 0 0 3px rgba(99,102,241,.08);
    }
    .f-error { font-size: .68rem; color: #E11D48; font-weight: 500; margin-top: .25rem; }

    .status-row { display: flex; gap: .5rem; margin-top: .75rem; }
    .status-opt { flex: 1; position: relative; }
    .status-opt input { position: absolute; opacity: 0; width: 0; height: 0; }
    .status-opt label {
        display: flex; align-items: center; gap: .5rem;
        padding: .6rem .8rem;
        border: 1.5px solid #E2E8F0;
        border-radius: 8px;
        background: #F8FAFC;
        cursor: pointer;
        font-size: .78rem; font-weight: 600;
        color: #64748B;
        transition: all .18s;
        user-select: none;
    }
    .status-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: #CBD5E1; flex-shrink: 0;
        transition: background .18s;
    }
    .status-opt input:checked + label {
        border-color: #6366F1;
        background: #EEF2FF;
        color: #4338CA;
    }
    .status-opt input:checked + label .status-dot { background: #6366F1; }
    .status-opt:first-child input:checked + label { border-color: #10B981; background: #ECFDF5; color: #065F46; }
    .status-opt:first-child input:checked + label .status-dot { background: #10B981; }

    .card-footer {
        padding: 1rem 1.75rem;
        border-top: 1px solid #F1F5F9;
        display: flex; align-items: center; justify-content: space-between;
    }
    @media (max-width: 560px) {
        .card-footer { flex-direction: column; gap: .75rem; }
        .btn-cancel, .btn-create { width: 100%; justify-content: center; }
    }
    
    .btn-cancel {
        font-size: .78rem; font-weight: 600; color: #94A3B8;
        text-decoration: none; padding: .6rem 1rem;
        border: 1.5px solid #E2E8F0; border-radius: 8px;
        transition: color .18s, border-color .18s;
    }
    .btn-cancel:hover { color: #475569; border-color: #CBD5E1; }

    .btn-create {
        display: inline-flex; align-items: center; gap: .4rem;
        background: #6366F1;
        color: #fff; font-size: .82rem; font-weight: 700;
        border: none; border-radius: 8px; padding: .65rem 1.4rem;
        cursor: pointer; font-family: 'Inter', sans-serif;
        box-shadow: 0 2px 8px rgba(99,102,241,.25);
        transition: all .18s;
    }
    .btn-create:hover { background: #4F46E5; transform: translateY(-1px); }
    .btn-create svg { width: 14px; height: 14px; }

    .pg-aside { display: flex; flex-direction: column; gap: 1rem; }

    .aside-card {
        background: #fff;
        border-radius: 14px;
        padding: 1.25rem 1.4rem;
        box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
    }
    .aside-icon {
        width: 36px; height: 36px; border-radius: 10px;
        background: #EEF2FF; color: #6366F1;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: .75rem;
    }
    .aside-icon svg { width: 18px; height: 18px; }
    .aside-title { font-size: .8rem; font-weight: 700; color: #1E1B4B; margin-bottom: .25rem; }
    .aside-body  { font-size: .74rem; color: #94A3B8; line-height: 1.6; font-weight: 400; }

    .tips-card { background: #fff; border-radius: 14px; padding: 1.25rem 1.4rem; box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05); }
    .tips-heading { font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: #CBD5E1; margin-bottom: .75rem; }
    .tip { display: flex; gap: .5rem; margin-bottom: .5rem; }
    .tip:last-child { margin-bottom: 0; }
    .tip-pip { width: 5px; height: 5px; border-radius: 50%; background: #6366F1; flex-shrink: 0; margin-top: 5px; }
    .tip-text { font-size: .72rem; color: #64748B; line-height: 1.5; }

    .required-note {
        font-size: .68rem; color: #94A3B8; margin-top: .5rem; font-weight: 400;
    }
    .required-note span { color: #6366F1; font-weight: 700; }
</style>

    <div class="pg-root">
        <div class="pg-wrap">

            {{-- ── Main form card ── --}}
            <div class="main-card">

                <div class="main-card-header">
                    <div class="header-inner">
                        <div class="header-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="header-title">New Class</p>
                            <p class="header-sub">Fill in the details to create a class.</p>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('classes.store') }}" id="class-form">
                        @csrf

                        {{-- Basic Info --}}
                        <div class="section-sep"><span>Basic Info</span></div>

                        <div class="f-grid">
                            <div class="f-field">
                                <label class="f-label">Class Name <span class="f-req">*</span></label>
                                <input type="text" name="class_name" value="{{ old('class_name') }}"
                                       class="f-input" placeholder="e.g. Grade 5" required>
                                @error('class_name')
                                    <p class="f-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="f-field">
                                <label class="f-label">Section</label>
                                <input type="text" name="section" value="{{ old('section') }}"
                                       class="f-input" placeholder="e.g. A">
                            </div>

                            <div class="f-field">
                                <label class="f-label">Capacity <span class="f-req">*</span></label>
                                <input type="number" name="capacity" value="{{ old('capacity', 30) }}"
                                       class="f-input" placeholder="30" min="1" required>
                                @error('capacity')
                                    <p class="f-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="f-field">
                                <label class="f-label">Room Number</label>
                                <input type="text" name="room_number" value="{{ old('room_number') }}"
                                       class="f-input" placeholder="e.g. B-204">
                            </div>
                        </div>

                        {{-- Assignment --}}
                        <div class="section-sep"><span>Assignment</span></div>

                        <div class="f-field">
                            <label class="f-label">Assign Teacher</label>
                            <select name="teacher_id" class="f-select">
                                <option value="">-- Select Teacher --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->name }} ({{ $teacher->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="section-sep"><span>Status</span></div>

                        <div class="status-row">
                            <div class="status-opt">
                                <input type="radio" name="status" id="status_active" value="active"
                                       {{ old('status', 'active') == 'active' ? 'checked' : '' }} required>
                                <label for="status_active">
                                    <span class="status-dot"></span> Active
                                </label>
                            </div>
                            <div class="status-opt">
                                <input type="radio" name="status" id="status_inactive" value="inactive"
                                       {{ old('status') == 'inactive' ? 'checked' : '' }}>
                                <label for="status_inactive">
                                    <span class="status-dot"></span> Inactive
                                </label>
                            </div>
                        </div>

                        <p class="required-note" style="margin-top:1.5rem;"><span>*</span> Required fields</p>

                    </form>
                </div>

                <div class="card-footer">
                    <a href="{{ route('classes.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" form="class-form" class="btn-create">
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Create Class
                    </button>
                </div>
            </div>

            {{-- ── Aside ── --}}
            <aside class="pg-aside">
                <div class="aside-card">
                    <div class="aside-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                        </svg>
                    </div>
                    <p class="aside-title">About Classes</p>
                    <p class="aside-body">A class groups students together under one teacher. Set the room, capacity, and section before saving to keep your schedule organized.</p>
                </div>

                <div class="tips-card">
                    <p class="tips-heading">Tips</p>
                    <div class="tip"><span class="tip-pip"></span><span class="tip-text">Use a clear name like "Grade 5 – A" so it's easy to find later.</span></div>
                    <div class="tip"><span class="tip-pip"></span><span class="tip-text">Capacity controls max student enrollment for this class.</span></div>
                    <div class="tip"><span class="tip-pip"></span><span class="tip-text">Set to Inactive if the class isn't running this term.</span></div>
                </div>
            </aside>

        </div>
    </div>

</x-app-layout>