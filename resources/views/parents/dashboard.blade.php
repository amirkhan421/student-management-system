<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('My Child Progress') }}</h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        .pp-root {
            font-family: 'Inter', sans-serif;
            background: #F0F2FA;
            min-height: 100vh;
            padding: 2rem 1.5rem;
        }

        /* ── Alert ── */
        .pp-alert {
            background: #FFFBEB;
            border: 1px solid #FCD34D;
            color: #92400E;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: .85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        /* ── Student Hero Card ── */
        .student-hero {
            background: linear-gradient(135deg, #1E1B4B 0%, #3730A3 60%, #6366F1 100%);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(99,102,241,.25);
        }
        .student-hero::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
        }
        .student-hero::after {
            content: '';
            position: absolute;
            bottom: -80px; right: 60px;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
        }
        .hero-inner {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            position: relative;
            z-index: 1;
        }
        .hero-avatar {
            width: 64px; height: 64px;
            border-radius: 18px;
            background: rgba(255,255,255,.15);
            border: 2px solid rgba(255,255,255,.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
        }
        .hero-name {
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.02em;
            margin-bottom: .2rem;
        }
        .hero-meta {
            font-size: .8rem;
            color: rgba(255,255,255,.65);
            font-weight: 500;
            display: flex;
            gap: 1rem;
        }
        .hero-pill {
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            padding: 2px 10px;
            font-size: .72rem;
            color: rgba(255,255,255,.9);
            font-weight: 600;
        }

        /* ── Stat Cards ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.4rem 1.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(0,0,0,.10); }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 16px 16px 0 0;
        }
        .stat-card.blue::before   { background: linear-gradient(90deg,#6366F1,#818CF8); }
        .stat-card.teal::before   { background: linear-gradient(90deg,#06B6D4,#67E8F9); }
        .stat-card.green::before  { background: linear-gradient(90deg,#10B981,#34D399); }
        .stat-card.rose::before   { background: linear-gradient(90deg,#F43F5E,#FB7185); }

        .stat-icon {
            width: 38px; height: 38px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: .9rem;
            font-size: 1rem;
        }
        .stat-card.blue  .stat-icon { background:#EEF2FF; color:#6366F1; }
        .stat-card.teal  .stat-icon { background:#ECFEFF; color:#06B6D4; }
        .stat-card.green .stat-icon { background:#ECFDF5; color:#10B981; }
        .stat-card.rose  .stat-icon { background:#FFF1F2; color:#F43F5E; }

        .stat-label { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#94A3B8; margin-bottom:.2rem; }
        .stat-value { font-size:1.7rem; font-weight:800; color:#1E1B4B; letter-spacing:-0.03em; line-height:1; }
        .stat-sub   { font-size:.72rem; color:#94A3B8; margin-top:.3rem; font-weight:500; }
        .stat-due   { font-size:.72rem; color:#F43F5E; margin-top:.3rem; font-weight:600; }

        /* Attendance bar */
        .att-bar-bg {
            background: #F1F5F9;
            border-radius: 99px;
            height: 6px;
            margin-top: .6rem;
            overflow: hidden;
        }
        .att-bar-fill {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg,#6366F1,#818CF8);
            transition: width .6s ease;
        }

        /* ── Section Cards ── */
        .section-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            margin-bottom: 1.5rem;
        }
        .section-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .section-title { font-size:.85rem; font-weight:700; color:#1E1B4B; }
        .section-dot { width:8px; height:8px; border-radius:50%; display:inline-block; }
        .section-dot.indigo  { background:#6366F1; }
        .section-dot.emerald { background:#10B981; }

        /* ── Tables ── */
        .pp-table { width:100%; border-collapse:collapse; }
        .pp-table thead th {
            background:#F8FAFC;
            padding:.7rem 1.5rem;
            text-align:left;
            font-size:.67rem;
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:#94A3B8;
        }
        .pp-table tbody td {
            padding:.95rem 1.5rem;
            font-size:.82rem;
            color:#334155;
            font-weight:500;
            border-bottom:1px solid #F1F5F9;
        }
        .pp-table tbody tr:last-child td { border-bottom:none; }
        .pp-table tbody tr:hover td { background:#FAFBFF; }

        .subject-name { font-weight:700; color:#1E1B4B; }

        /* Grade badge colours */
        .grade-badge {
            display:inline-block;
            border-radius:8px;
            padding:3px 10px;
            font-size:.72rem;
            font-weight:700;
        }
        .grade-a { background:#ECFDF5; color:#059669; }
        .grade-b { background:#EFF6FF; color:#2563EB; }
        .grade-c { background:#FFFBEB; color:#D97706; }
        .grade-d { background:#FFF7ED; color:#EA580C; }
        .grade-f { background:#FFF1F2; color:#E11D48; }

        .marks-text { color:#475569; }
        .exam-chip {
            display:inline-block;
            background:#F1F5F9;
            color:#64748B;
            border-radius:6px;
            padding:2px 9px;
            font-size:.73rem;
            font-weight:600;
            text-transform:capitalize;
        }

        /* Status chips */
        .status-paid    { background:#ECFDF5; color:#059669; }
        .status-unpaid  { background:#FFF1F2; color:#E11D48; }
        .status-partial { background:#FFFBEB; color:#D97706; }
        .status-chip {
            display:inline-block;
            border-radius:8px;
            padding:3px 10px;
            font-size:.72rem;
            font-weight:700;
        }

        .empty-state { padding:3rem; text-align:center; color:#94A3B8; font-size:.85rem; }

        .max-wrap { max-width:1280px; margin:0 auto; }
    </style>

    <div class="pp-root">
        <div class="max-wrap">

            @if(!$student)
                <div class="pp-alert">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    No student linked to your account. Please contact the school administration.
                </div>
            @else

            {{-- ── Student Hero ── --}}
            <div class="student-hero">
                <div class="hero-inner">
                    <div class="hero-avatar">{{ strtoupper(substr($student->full_name, 0, 2)) }}</div>
                    <div>
                        <p class="hero-name">{{ $student->full_name }}</p>
                        <div class="hero-meta">
                            <span class="hero-pill">Roll # {{ $student->roll_no }}</span>
                            <span class="hero-pill">{{ $student->class->class_name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Stats Row ── --}}
            <div class="stat-grid">

                {{-- Attendance --}}
                <div class="stat-card blue">
                    <div class="stat-icon">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <p class="stat-label">Attendance</p>
                    <p class="stat-value">{{ $attendancePercent }}%</p>
                    <div class="att-bar-bg"><div class="att-bar-fill" style="width:{{ $attendancePercent }}%"></div></div>
                    <p class="stat-sub">{{ $presentDays }} / {{ $totalDays }} days present</p>
                </div>

                {{-- Total Fees --}}
                <div class="stat-card teal">
                    <div class="stat-icon">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    </div>
                    <p class="stat-label">Total Fees</p>
                    <p class="stat-value" style="font-size:1.35rem;">Rs. {{ number_format($totalFee) }}</p>
                </div>

                {{-- Paid / Due --}}
                <div class="stat-card {{ $paidFee >= $totalFee ? 'green' : 'rose' }}">
                    <div class="stat-icon">
                        @if($paidFee >= $totalFee)
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        @else
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        @endif
                    </div>
                    <p class="stat-label">Paid</p>
                    <p class="stat-value" style="font-size:1.35rem;">Rs. {{ number_format($paidFee) }}</p>
                    @if($totalFee > $paidFee)
                        <p class="stat-due">Due: Rs. {{ number_format($totalFee - $paidFee) }}</p>
                    @else
                        <p class="stat-sub">Fully cleared ✓</p>
                    @endif
                </div>

            </div>

            {{-- ── Results Table ── --}}
            <div class="section-card">
                <div class="section-header">
                    <span class="section-dot indigo"></span>
                    <p class="section-title">Exam Results</p>
                </div>
                <table class="pp-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Marks</th>
                            <th>Grade</th>
                            <th>Exam Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($results as $r)
                        <tr>
                            <td><span class="subject-name">{{ $r->subject->subject_name }}</span></td>
                            <td>
                                <span class="marks-text">{{ $r->marks_obtained }}</span>
                                <span style="color:#CBD5E1;">/</span>
                                <span style="color:#94A3B8;">{{ $r->total_marks }}</span>
                            </td>
                            <td>
                                @php
                                    $g = strtoupper($r->grade);
                                    $gc = str_starts_with($g,'A') ? 'grade-a' : (str_starts_with($g,'B') ? 'grade-b' : (str_starts_with($g,'C') ? 'grade-c' : (str_starts_with($g,'D') ? 'grade-d' : 'grade-f')));
                                @endphp
                                <span class="grade-badge {{ $gc }}">{{ $r->grade }}</span>
                            </td>
                            <td><span class="exam-chip">{{ $r->exam_type }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="empty-state">No results recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ── Fee Details Table ── --}}
            <div class="section-card">
                <div class="section-header">
                    <span class="section-dot emerald"></span>
                    <p class="section-title">Fee Details</p>
                </div>
                <table class="pp-table">
                    <thead>
                        <tr>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fees as $fee)
                        <tr>
                            <td style="font-weight:600; color:#1E1B4B;">{{ $fee->fee_type }}</td>
                            <td>Rs. {{ number_format($fee->amount) }}</td>
                            <td>Rs. {{ number_format($fee->paid_amount) }}</td>
                            <td>
                                @php
                                    $sc = $fee->status == 'paid' ? 'status-paid' : ($fee->status == 'partial' ? 'status-partial' : 'status-unpaid');
                                @endphp
                                <span class="status-chip {{ $sc }}">{{ ucfirst($fee->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="empty-state">No fee records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @endif
        </div>
    </div>
</x-app-layout>