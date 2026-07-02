<x-app-layout>
   

   <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    .rp-root {
        font-family: 'Inter', sans-serif;
        background: #F0F2FA;
        min-height: 100vh;
        padding: 2rem 1.5rem;
        padding-top: 0%;
    }
    .rp-inner { max-width: 1200px; margin: 0 auto; }

   .rp-intro {
    position: relative;
    margin-bottom: 2rem;
    padding-bottom: 1.25rem;
    border-bottom: 2px solid #E2E8F0;
    text-align: center;
}

.rp-intro > div {
    text-align: center;
}

.rp-badge {
    position: absolute;
    right: 0;
    top: 0;
}
.rp-page-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #1E1B4B;
    letter-spacing: -.02em;
    line-height: 1.2;

}
.rp-page-sub {
    font-size: .85rem;
    color: #64748B;
    font-weight: 500;
    margin-top: .25rem;
}
.rp-badge {
    background: #EEF2FF;
    color: #6366F1;
    font-size: .7rem;
    font-weight: 700;
    padding: .35rem .8rem;
    border-radius: 20px;
    white-space: nowrap;
    letter-spacing: .04em;
}

    .rp-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    @media (max-width: 768px) { .rp-grid { grid-template-columns: 1fr; } }

    .rp-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.05);
    }

    .rp-card-top {
        padding: 1.3rem 1.5rem 1rem;
        border-bottom: 1px solid #F1F5F9;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }
    .rp-icon {
        width: 42px; height: 42px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .rp-icon svg { width: 20px; height: 20px; }
    .ic-blue   { background: #EEF2FF; color: #6366F1; }
    .ic-emerald { background: #ECFDF5; color: #10B981; }
    .ic-purple { background: #F5F3FF; color: #8B5CF6; }
    .ic-amber  { background: #FFFBEB; color: #F59E0B; }

    .rp-card-label {
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #CBD5E1;
        margin-bottom: .15rem;
    }
    .rp-card-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1E1B4B;
        letter-spacing: -.01em;
    }

    .rp-card-body { padding: 1.25rem 1.5rem 1.5rem; }

    .rp-field { margin-bottom: .85rem; }
    .rp-field:last-of-type { margin-bottom: 0; }

    .rp-field-label {
        display: block;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #94A3B8;
        margin-bottom: .4rem;
    }

    .rp-select, .rp-date {
        width: 100%;
        background: #F8FAFC url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%2394A3B8' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 1rem center;
        border: 1.5px solid #E2E8F0;
        border-radius: 10px;
        padding: .8rem 1rem;
        font-size: .88rem;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        color: #1E293B;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
        transition: border-color .18s, box-shadow .18s;
    }
    .rp-date {
        background-image: none;
        padding-right: 1rem;
    }
    .rp-select:focus, .rp-date:focus {
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99,102,241,.1);
        background-color: #FAFBFF;
    }

    .rp-divider {
        height: 1px;
        background: #F1F5F9;
        margin: 1rem 0 1.1rem;
    }

    .rp-submit {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .85rem 1rem;
        border: none;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: .88rem;
        font-weight: 700;
        cursor: pointer;
        transition: opacity .18s, transform .14s;
        letter-spacing: -.01em;
        text-decoration: none;
    }
    .rp-submit:hover { opacity: .88; transform: translateY(-1px); }
    .rp-submit:active { transform: translateY(0); }
    .rp-submit svg { width: 15px; height: 15px; }

    .btn-blue   { background: #6366F1; color: #fff; box-shadow: 0 3px 12px rgba(99,102,241,.25); }
    .btn-emerald { background: #10B981; color: #fff; box-shadow: 0 3px 12px rgba(16,185,129,.22); }
    .btn-purple { background: #8B5CF6; color: #fff; box-shadow: 0 3px 12px rgba(139,92,246,.22); }
    .btn-amber  { background: #F59E0B; color: #fff; box-shadow: 0 3px 12px rgba(245,158,11,.22); }
    .btn-green  { background: #22C55E; color: #fff; box-shadow: 0 3px 12px rgba(34,197,94,.22); margin-top: .6rem; }

    .btn-group { display: flex; flex-direction: column; }
</style>

    <div class="rp-root">
        <div class="rp-inner">

            <div class="rp-intro">
    <div>
        <p class="rp-page-title">Reports Dashboard</p>
        <p class="rp-page-sub">Generate and download PDF & Excel reports for your school data.</p>
    </div>
    <span class="rp-badge">4 Reports Available</span>
</div>

            <div class="rp-grid">

                {{-- 1. Class-wise Student List --}}
                <div class="rp-card">
                    <div class="rp-card-top">
                        <div class="rp-icon ic-blue">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div>
                            <p class="rp-card-label">Student</p>
                            <p class="rp-card-title">Class-wise list</p>
                        </div>
                    </div>
                    <div class="rp-card-body">
                        <form id="form-class-students" method="GET" action="{{ route('reports.class-students') }}">
                            <div class="rp-field">
                                <label class="rp-field-label">Class</label>
                                <select name="class_id" class="rp-select cls-select" required>
                                    <option value="">— Select class —</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="rp-divider"></div>
                            <div class="btn-group">
                                <button type="submit" class="rp-submit btn-blue">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download PDF
                                </button>
                                <a href="#" class="rp-submit btn-green cls-excel">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download Excel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- 2. All Students Report --}}
                <div class="rp-card">
                    <div class="rp-card-top">
                        <div class="rp-icon ic-emerald">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div>
                            <p class="rp-card-label">Student</p>
                            <p class="rp-card-title">All students</p>
                        </div>
                    </div>
                    <div class="rp-card-body">
                        <form id="form-all-students" method="GET" action="{{ route('reports.all-students') }}">
                            <div class="rp-field">
                                <label class="rp-field-label">Class</label>
                                <select name="class_id" class="rp-select all-sel1">
                                    <option value="">All classes</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="rp-field">
                                <label class="rp-field-label">Status</label>
                                <select name="status" class="rp-select all-sel2">
                                    <option value="">All statuses</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="rp-divider"></div>
                            <div class="btn-group">
                                <button type="submit" class="rp-submit btn-emerald">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download PDF
                                </button>
                                <a href="#" class="rp-submit btn-green all-excel">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download Excel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- 3. Fee Collection Report --}}
                <div class="rp-card">
                    <div class="rp-card-top">
                        <div class="rp-icon ic-purple">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        </div>
                        <div>
                            <p class="rp-card-label">Finance</p>
                            <p class="rp-card-title">Fee collection</p>
                        </div>
                    </div>
                    <div class="rp-card-body">
                        <form id="form-fee" method="GET" action="{{ route('reports.fee') }}">
                            <div class="rp-field">
                                <label class="rp-field-label">Class</label>
                                <select name="class_id" class="rp-select fee-sel1">
                                    <option value="">All classes</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="rp-field">
                                <label class="rp-field-label">Status</label>
                                <select name="status" class="rp-select fee-sel2">
                                    <option value="">All statuses</option>
                                    <option value="paid">Paid</option>
                                    <option value="unpaid">Unpaid</option>
                                    <option value="partial">Partial</option>
                                </select>
                            </div>
                            <div class="rp-divider"></div>
                            <div class="btn-group">
                                <button type="submit" class="rp-submit btn-purple">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download PDF
                                </button>
                                <a href="#" class="rp-submit btn-green fee-excel">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download Excel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- 4. Attendance Report --}}
                <div class="rp-card">
                    <div class="rp-card-top">
                        <div class="rp-icon ic-amber">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div>
                            <p class="rp-card-label">Attendance</p>
                            <p class="rp-card-title">Daily attendance</p>
                        </div>
                    </div>
                    <div class="rp-card-body">
                        <form id="form-attendance" method="GET" action="{{ route('reports.attendance') }}">
                            <div class="rp-field">
                                <label class="rp-field-label">Class</label>
                                <select name="class_id" class="rp-select att-sel" required>
                                    <option value="">— Select class —</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="rp-field">
                                <label class="rp-field-label">Date</label>
                                <input type="date" name="date" value="{{ date('Y-m-d') }}" class="rp-date att-date" required>
                            </div>
                            <div class="rp-divider"></div>
                            <div class="btn-group">
                                <button type="submit" class="rp-submit btn-amber">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download PDF
                                </button>
                                <a href="#" class="rp-submit btn-green att-excel">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download Excel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
    // Class Student List Excel
    document.querySelector('.cls-excel').addEventListener('click', function(e) {
        e.preventDefault();
        var c = document.querySelector('.cls-select').value;
        if(!c) { alert('Please select a class'); return; }
        window.location = '{{ route("reports.class-students-excel") }}?class_id=' + c;
    });
    // All Students Excel
    document.querySelector('.all-excel').addEventListener('click', function(e) {
        e.preventDefault();
        var c = document.querySelector('.all-sel1').value;
        var s = document.querySelector('.all-sel2').value;
        window.location = '{{ route("reports.all-students-excel") }}?class_id=' + c + '&status=' + s;
    });
    // Fee Excel
    document.querySelector('.fee-excel').addEventListener('click', function(e) {
        e.preventDefault();
        var c = document.querySelector('.fee-sel1').value;
        var s = document.querySelector('.fee-sel2').value;
        window.location = '{{ route("reports.fee-excel") }}?class_id=' + c + '&status=' + s;
    });
    // Attendance Excel
    document.querySelector('.att-excel').addEventListener('click', function(e) {
        e.preventDefault();
        var c = document.querySelector('.att-sel').value;
        var d = document.querySelector('.att-date').value;
        if(!c) { alert('Please select a class'); return; }
        window.location = '{{ route("reports.attendance-excel") }}?class_id=' + c + '&date=' + d;
    });
    </script>

</x-app-layout>