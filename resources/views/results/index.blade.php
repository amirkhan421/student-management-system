<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .r-root { font-family: 'Inter', sans-serif; }
        
        .r-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;
        }
        .r-title { font-size: 1.25rem; font-weight: 800; color: #1E1B4B; letter-spacing: -.02em; }
        
        .r-btn-group { display: flex; gap: .5rem; align-items: center; }
        .r-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .5rem 1rem; border-radius: 10px;
            font-size: .8rem; font-weight: 600; text-decoration: none;
            transition: all .2s; font-family: 'Inter', sans-serif;
        }
        .r-btn-outline {
            background: #fff; color: #6366F1;
            border: 1.5px solid #E0E7FF;
        }
        .r-btn-outline:hover { background: #EEF2FF; border-color: #6366F1; }
        .r-btn-primary {
            background: #6366F1; color: #fff;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .r-btn-primary:hover { background: #4F46E5; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(99,102,241,.35); }
        
        .r-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            margin-bottom: 1.25rem; overflow: hidden;
        }
        .r-filter-body { padding: 1.25rem 1.5rem; }
        .r-filter-row { display: flex; gap: .75rem; flex-wrap: wrap; align-items: end; }
        .r-select {
            padding: .6rem 1rem; border: 1.5px solid #E2E8F0;
            border-radius: 10px; font-size: .82rem; background: #F8FAFC;
            font-family: 'Inter', sans-serif; color: #334155; min-width: 150px;
            transition: all .2s;
        }
        .r-select:focus { outline: none; border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.08); }
        .r-btn-filter {
            padding: .6rem 1.2rem; background: #6366F1; color: #fff;
            border: none; border-radius: 10px; font-size: .82rem; font-weight: 600;
            cursor: pointer; font-family: 'Inter', sans-serif;
            display: inline-flex; align-items: center; gap: .35rem;
            transition: all .2s;
        }
        .r-btn-filter:hover { background: #4F46E5; }
        
        .r-table-wrap { overflow-x: auto; }
        .r-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .r-table thead th {
            background: #F8FAFC; padding: .85rem 1.25rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8;
        }
        .r-table tbody td {
            padding: .9rem 1.25rem; border-bottom: 1px solid #F1F5F9;
            color: #334155;
        }
        .r-table tbody tr:hover td { background: #FAFBFF; }
        .r-table tbody tr:last-child td { border-bottom: none; }
        
        .r-student-name { font-weight: 700; color: #1E1B4B; display: flex; align-items: center; gap: .5rem; }
        .r-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; font-size: .65rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .r-grade {
            display: inline-block; padding: .25rem .7rem; border-radius: 14px;
            font-size: .7rem; font-weight: 700;
        }
        .r-grade-a { background: #D1FAE5; color: #065F46; }
        .r-grade-b { background: #DBEAFE; color: #1E40AF; }
        .r-grade-c { background: #FEF3C7; color: #92400E; }
        .r-grade-f { background: #FEE2E2; color: #991B1B; }
        
        .r-empty { padding: 3rem 0; text-align: center; color: #94A3B8; }
        .r-empty-icon { font-size: 2.5rem; margin-bottom: .5rem; }
        
        .r-pagination { padding: .75rem 1.25rem; border-top: 1px solid #F1F5F9; }
        
        .r-alert {
            display: flex; align-items: center; gap: .6rem;
            padding: .85rem 1.25rem; border-radius: 12px; margin-bottom: 1rem;
            font-size: .84rem; font-weight: 500;
        }
        .r-alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
    </style>

    <div class="r-root" style="padding: 1.5rem;">
        <div style="max-width: 1200px; margin: 0 auto;">
            
            <!-- Header -->
            <div class="r-header-bar">
                <div>
                    <h2 class="r-title">Results</h2>
                    <p style="font-size: .78rem; color: #94A3B8; margin-top: .2rem;">View and manage student examination results</p>
                </div>
                <div class="r-btn-group">
                    <a href="{{ route('results.report-card') }}" class="r-btn r-btn-outline">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        Report Card
                    </a>
                    <a href="{{ route('results.create') }}" class="r-btn r-btn-primary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add Results
                    </a>
                </div>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="r-alert r-alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Card -->
            <div class="r-card">
                <div class="r-filter-body">
                    <form method="GET" action="{{ route('results.index') }}">
                        <div class="r-filter-row">
                            <select name="class_id" class="r-select">
                                <option value="">🏫 All Classes</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                            <select name="exam_type" class="r-select">
                                <option value="">📋 All Exams</option>
                                <option value="midterm" {{ request('exam_type') == 'midterm' ? 'selected' : '' }}>📝 Midterm</option>
                                <option value="final" {{ request('exam_type') == 'final' ? 'selected' : '' }}>📝 Final</option>
                            </select>
                            <button type="submit" class="r-btn-filter">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                                Filter
                            </button>
                            @if(request('class_id') || request('exam_type'))
                                <a href="{{ route('results.index') }}" style="font-size:.78rem;color:#6366F1;text-decoration:none;font-weight:600;padding:.6rem 0;">Clear</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Card -->
            <div class="r-card">
                <div class="r-table-wrap">
                    <table class="r-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Subject</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Exam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($results as $result)
                            <tr>
                                <td>
                                    <span class="r-student-name">
                                        <span class="r-avatar">{{ strtoupper(substr($result->student->first_name ?? '?', 0, 2)) }}</span>
                                        {{ $result->student->full_name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $result->subject->subject_name ?? 'N/A' }}</td>
                                <td>
                                    <span style="font-weight: 700; color: #1E1B4B;">{{ $result->marks_obtained }}</span>
                                    <span style="color: #94A3B8;"> / {{ $result->total_marks }}</span>
                                </td>
                                <td>
                                    @php
                                        $gradeClass = 'r-grade-b';
                                        if(in_array($result->grade, ['A+','A'])) $gradeClass = 'r-grade-a';
                                        elseif(in_array($result->grade, ['D','F'])) $gradeClass = 'r-grade-f';
                                        elseif($result->grade == 'C') $gradeClass = 'r-grade-c';
                                    @endphp
                                    <span class="r-grade {{ $gradeClass }}">{{ $result->grade }}</span>
                                </td>
                                <td><span style="text-transform: capitalize; font-weight: 500;">{{ $result->exam_type }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="r-empty">
                                        <div class="r-empty-icon">📭</div>
                                        <p style="font-weight: 600;">No results found</p>
                                        <p style="font-size: .78rem; margin-top: .25rem;">Add results to see them here</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($results->count() > 0)
                    <div class="r-pagination">{{ $results->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>