<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .rc-root { font-family: 'Inter', sans-serif; }
        
       
       
       
        
        .rc-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            margin-bottom: 1.25rem; overflow: hidden;
        }
        .rc-card-body { padding: 1.5rem; }
        
        .rc-select-row { display: flex; gap: .75rem; flex-wrap: wrap; align-items: end; }
        .rc-select {
            padding: .65rem 1rem; border: 1.5px solid #E2E8F0;
            border-radius: 10px; font-size: .84rem; background: #F8FAFC;
            font-family: 'Inter', sans-serif; color: #334155; min-width: 280px;
            transition: all .2s; flex: 1;
        }
        .rc-select:focus { outline: none; border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.08); }
        
        .rc-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .65rem 1.3rem; border-radius: 10px;
            font-size: .84rem; font-weight: 600; text-decoration: none;
            transition: all .2s; font-family: 'Inter', sans-serif;
            border: none; cursor: pointer;
        }
        .rc-btn-primary {
            background: #6366F1; color: #fff;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .rc-btn-primary:hover { background: #4F46E5; transform: translateY(-1px); }
        
        /* Student info banner */
        .rc-banner {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; padding: 1.5rem 1.75rem;
            border-radius: 16px 16px 0 0; display: flex; gap: 1rem;
            align-items: center; flex-wrap: wrap;
        }
        .rc-banner-avatar {
            width: 60px; height: 60px; border-radius: 50%;
            background: rgba(255,255,255,.2); border: 3px solid rgba(255,255,255,.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; font-weight: 800; flex-shrink: 0;
        }
        .rc-banner-info h3 { font-size: 1.2rem; font-weight: 800; margin: 0; }
        .rc-banner-info p { font-size: .8rem; opacity: .85; margin-top: .25rem; }
        .rc-badge {
            display: inline-block; padding: .2rem .6rem; border-radius: 12px;
            font-size: .68rem; font-weight: 700; background: rgba(255,255,255,.2);
            margin-left: .5rem;
        }
        
        /* Summary Cards */
        .rc-summary {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;
            padding: 1.25rem 1.75rem; border-bottom: 1px solid #F1F5F9;
        }
        @media (max-width: 600px) { .rc-summary { grid-template-columns: 1fr; } }
        .rc-sum-item { text-align: center; }
        .rc-sum-value { font-size: 1.4rem; font-weight: 800; color: #1E1B4B; }
        .rc-sum-label { font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-top: .15rem; }
        
        .rc-table-wrap { overflow-x: auto; }
        .rc-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .rc-table thead th {
            background: #F8FAFC; padding: .85rem 1.5rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8;
        }
        .rc-table tbody td {
            padding: .85rem 1.5rem; border-bottom: 1px solid #F1F5F9; color: #334155;
        }
        .rc-table tbody tr:hover td { background: #FAFBFF; }
        .rc-table tbody tr:last-child td { border-bottom: none; }
        
        .rc-grade {
            display: inline-block; padding: .25rem .75rem; border-radius: 14px;
            font-size: .7rem; font-weight: 700;
        }
        .rc-grade-a { background: #D1FAE5; color: #065F46; }
        .rc-grade-b { background: #DBEAFE; color: #1E40AF; }
        .rc-grade-c { background: #FEF3C7; color: #92400E; }
        .rc-grade-f { background: #FEE2E2; color: #991B1B; }
        
        .rc-empty { padding: 3rem 0; text-align: center; color: #94A3B8; }
        .rc-empty-icon { font-size: 3rem; margin-bottom: .5rem; }
        
        .rc-back-btn {
            display: inline-flex; align-items: center; gap: .35rem;
            color: #64748B; font-size: .82rem; font-weight: 600;
            text-decoration: none; margin-top: 1rem; transition: color .2s;
        }
        .rc-back-btn:hover { color: #1E1B4B; }
    </style>

    <div class="rc-root" style="padding: 1.5rem;">
        <div style="max-width: 1000px; margin: 0 auto;">
            
            

            <!-- Select Student Card -->
            <div class="rc-card">
                <div class="rc-card-body">
                    <form method="GET" action="{{ route('results.report-card') }}">
                        <div class="rc-select-row">
                            <select name="student_id" class="rc-select" required>
                                <option value="">🔍 Select a student...</option>
                                @foreach($students as $s)
                                    <option value="{{ $s->id }}" {{ request('student_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->full_name }} ({{ $s->roll_no }})
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="rc-btn rc-btn-primary">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                View Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($student)
            <!-- Student Report Card -->
            <div class="rc-card">
                <!-- Banner -->
                <div class="rc-banner">
                    <div class="rc-banner-avatar">{{ strtoupper(substr($student->first_name, 0, 2)) }}</div>
                    <div class="rc-banner-info">
                        <h3>{{ $student->full_name }} <span class="rc-badge">{{ $student->roll_no }}</span></h3>
                        <p>Class: {{ $student->class->class_name ?? 'N/A' }} | Gender: {{ ucfirst($student->gender ?? 'N/A') }}</p>
                    </div>
                </div>

                <!-- Summary -->
                @php
                    $totalMarks = $results->sum('marks_obtained');
                    $totalMax = $results->sum('total_marks');
                    $avgPercent = $results->count() > 0 ? round(($totalMarks / $totalMax) * 100, 1) : 0;
                @endphp
                <div class="rc-summary">
                    <div class="rc-sum-item">
                        <div class="rc-sum-value">{{ $results->count() }}</div>
                        <div class="rc-sum-label">Subjects</div>
                    </div>
                    <div class="rc-sum-item">
                        <div class="rc-sum-value">{{ $avgPercent }}%</div>
                        <div class="rc-sum-label">Average</div>
                    </div>
                    <div class="rc-sum-item">
                        <div class="rc-sum-value">{{ $totalMarks }}/{{ $totalMax }}</div>
                        <div class="rc-sum-label">Total Marks</div>
                    </div>
                </div>

                <!-- Results Table -->
                <div class="rc-table-wrap">
                    <table class="rc-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Marks</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Exam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($results as $index => $r)
                            @php
                                $percent = $r->total_marks > 0 ? round(($r->marks_obtained / $r->total_marks) * 100, 1) : 0;
                                $gradeClass = 'rc-grade-b';
                                if(in_array($r->grade, ['A+','A'])) $gradeClass = 'rc-grade-a';
                                elseif(in_array($r->grade, ['D','F'])) $gradeClass = 'rc-grade-f';
                                elseif($r->grade == 'C') $gradeClass = 'rc-grade-c';
                            @endphp
                            <tr>
                                <td style="color:#94A3B8;">{{ $index + 1 }}</td>
                                <td style="font-weight:600;">{{ $r->subject->subject_name ?? 'N/A' }}</td>
                                <td>
                                    <span style="font-weight:700;color:#1E1B4B;">{{ $r->marks_obtained }}</span>
                                    <span style="color:#94A3B8;">/{{ $r->total_marks }}</span>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:.5rem;">
                                        <div style="width:60px;height:5px;background:#E2E8F0;border-radius:3px;overflow:hidden;">
                                            <div style="height:100%;border-radius:3px;background:
                                        {{ $percent >= 60 ? '#10B981' : ($percent >= 40 ? '#F59E0B' : '#EF4444') }};width:{{ $percent }}%;"></div>
                                        </div>
                                        <span style="font-size:.75rem;font-weight:600;">{{ $percent }}%</span>
                                    </div>
                                </td>
                                <td><span class="rc-grade {{ $gradeClass }}">{{ $r->grade }}</span></td>
                                <td style="text-transform:capitalize;">{{ $r->exam_type }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">
                                    <div class="rc-empty">
                                        <div class="rc-empty-icon">📭</div>
                                        <p style="font-weight:600;">No results found</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <a href="{{ route('results.index') }}" class="rc-back-btn">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Results
            </a>

        </div>
    </div>
</x-app-layout>