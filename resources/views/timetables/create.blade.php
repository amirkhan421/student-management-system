<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .tt-wrap { font-family: 'Inter', sans-serif; padding: 1.5rem; }
        .tt-card {
            width: 100%; max-width: 100%;
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 4px 16px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .tt-card-header {
            background: linear-gradient(135deg, #1E1B4B, #3730A3);
            padding: 1.3rem 1.8rem; color: #fff;
            display: flex; align-items: center; gap: .75rem;
        }
        .tt-header-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .tt-header-icon svg { width: 18px; height: 18px; color: #fff; }
        .tt-card-title { font-size: .95rem; font-weight: 700; }
        .tt-card-sub { font-size: .72rem; opacity: .7; font-weight: 400; margin-top: 2px; }

        .tt-body { padding: 1.8rem; }

        .tt-error {
            background: #FFF1F2; border: 1px solid #FECDD3;
            border-radius: 10px; padding: .85rem 1rem;
            margin-bottom: 1.5rem; font-size: .78rem; color: #E11D48; font-weight: 500;
        }
        .tt-error ul { padding-left: 1rem; margin: 0; }
        .tt-error li { margin-bottom: .15rem; }

        .tt-grid { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem 1.25rem; }
        @media(max-width:900px) { .tt-grid { grid-template-columns: 1fr 1fr; } }
        @media(max-width:500px) { .tt-grid { grid-template-columns: 1fr; } }

        .tt-label {
            display: block; font-size: .7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .07em;
            color: #64748B; margin-bottom: .4rem;
        }
        .tt-required { color: #6366F1; margin-left: 2px; }

        .tt-select, .tt-input {
            width: 100%;
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 9px;
            padding: .72rem .9rem;
            font-size: .83rem;
            font-family: 'Inter', sans-serif;
            font-weight: 500; color: #1E293B;
            outline: none; transition: border-color .2s, box-shadow .2s;
            appearance: none; -webkit-appearance: none;
        }
        .tt-select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%2394A3B8' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right .85rem center; padding-right: 2.2rem; }
        .tt-select:focus, .tt-input:focus {
            border-color: #6366F1;
            background: #FAFBFF;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }

        .tt-section {
            display: flex; align-items: center; gap: .6rem;
            margin: 1.4rem 0 1rem;
        }
        .tt-section-label {
            font-size: .65rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .1em; color: #CBD5E1; white-space: nowrap;
        }
        .tt-section-line { flex: 1; height: 1px; background: #F1F5F9; }

        .tt-footer {
            margin: 0 -1.8rem -1.8rem; margin-top: 1.5rem;
            padding: 1.2rem 1.8rem;
            border-top: 1px solid #F1F5F9;
            display: flex; align-items: center; justify-content: flex-end; gap: .75rem;
        }
        .btn-cancel {
            font-size: .82rem; font-weight: 600; color: #94A3B8;
            text-decoration: none; padding: .65rem 1.1rem;
            border-radius: 8px; border: 1.5px solid #E2E8F0;
            transition: color .2s, border-color .2s;
        }
        .btn-cancel:hover { color: #475569; border-color: #CBD5E1; }
        .btn-save {
            display: inline-flex; align-items: center; gap: .45rem;
            background: #6366F1; color: #fff; font-size: .85rem; font-weight: 700;
            border: none; border-radius: 9px;
            padding: .72rem 1.4rem;
            cursor: pointer; font-family: 'Inter', sans-serif;
            box-shadow: 0 4px 16px rgba(99,102,241,.3);
            transition: opacity .2s, transform .15s;
        }
        .btn-save:hover { opacity: .92; transform: translateY(-1px); }
        .btn-save:active { transform: translateY(0); }
        .btn-save svg { width: 14px; height: 14px; }
    </style>

    <div class="tt-wrap">
        <div class="tt-card">
            <div class="tt-card-header">
                <div class="tt-header-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <div>
                    <p class="tt-card-title">New Timetable Entry</p>
                    <p class="tt-card-sub">Fill in the details to schedule a class period.</p>
                </div>
            </div>

            <div class="tt-body">
                @if ($errors->any())
                    <div class="tt-error">
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('timetables.store') }}">
                    @csrf

                    <div class="tt-grid">
                        <div>
                            <label class="tt-label">Class <span class="tt-required">*</span></label>
                            <select name="class_id" class="tt-select" required>
                                <option value="">— Select Class —</option>
                                @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->class_name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="tt-label">Subject <span class="tt-required">*</span></label>
                            <select name="subject_id" class="tt-select" required>
                                <option value="">— Select Subject —</option>
                                @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->subject_name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="tt-label">Teacher</label>
                            <select name="teacher_id" class="tt-select">
                                <option value="">— Select —</option>
                                @foreach($teachers as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="tt-label">Room Number</label>
                            <input type="text" name="room_number" class="tt-input" placeholder="e.g. A-101">
                        </div>
                        <div>
                            <label class="tt-label">Day <span class="tt-required">*</span></label>
                            <select name="day" class="tt-select" required>
                                <option value="">— Select Day —</option>
                                <option value="monday">Monday</option><option value="tuesday">Tuesday</option>
                                <option value="wednesday">Wednesday</option><option value="thursday">Thursday</option>
                                <option value="friday">Friday</option><option value="saturday">Saturday</option>
                            </select>
                        </div>
                        <div>
                            <label class="tt-label">Start Time <span class="tt-required">*</span></label>
                            <input type="time" name="start_time" class="tt-input" required>
                        </div>
                        <div>
                            <label class="tt-label">End Time <span class="tt-required">*</span></label>
                            <input type="time" name="end_time" class="tt-input" required>
                        </div>
                        <div></div>
                    </div>

                    <div class="tt-footer">
                        <a href="{{ route('timetables.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-save">
                            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            Save Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>