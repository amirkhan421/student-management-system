<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        .dash-root {
            font-family: 'Inter', sans-serif;
            background: #F0F2FA;
            min-height: 100vh;
            padding: 0rem 1rem;
        }

        .dash-heading {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1E1B4B;
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
        }
        .dash-subheading {
            font-size: 0.8rem;
            color: #94A3B8;
            margin-bottom: 2rem;
            font-weight: 500;
        }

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
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,.10);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 16px 16px 0 0;
        }
        .stat-card.indigo::before  { background: linear-gradient(90deg, #6366F1, #818CF8); }
        .stat-card.emerald::before { background: linear-gradient(90deg, #10B981, #34D399); }
        .stat-card.amber::before   { background: linear-gradient(90deg, #F59E0B, #FCD34D); }
        .stat-card.purple::before  { background: linear-gradient(90deg, #8B5CF6, #A78BFA); }
        .stat-card.rose::before    { background: linear-gradient(90deg, #F43F5E, #FB7185); }
        .stat-card.teal::before    { background: linear-gradient(90deg, #06B6D4, #67E8F9); }
        .stat-card.green::before   { background: linear-gradient(90deg, #22C55E, #86EFAC); }
        .stat-card.yellow-custom::before { background: linear-gradient(90deg, #F59E0B, #FBBF24); }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .stat-card.indigo  .stat-icon { background: #EEF2FF; color: #6366F1; }
        .stat-card.emerald .stat-icon { background: #ECFDF5; color: #10B981; }
        .stat-card.amber   .stat-icon { background: #FFFBEB; color: #F59E0B; }
        .stat-card.purple  .stat-icon { background: #F5F3FF; color: #8B5CF6; }
        .stat-card.rose    .stat-icon { background: #FFF1F2; color: #F43F5E; }
        .stat-card.teal    .stat-icon { background: #ECFEFF; color: #06B6D4; }
        .stat-card.green   .stat-icon { background: #F0FDF4; color: #22C55E; }
        .stat-card.yellow-custom .stat-icon { background: #FFFBEB; color: #D97706; }

        .stat-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #94A3B8;
            margin-bottom: .25rem;
        }
        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1E1B4B;
            letter-spacing: -0.03em;
            line-height: 1;
        }
        .stat-value.green-val { color: #059669; }
        .stat-value.red-val   { color: #E11D48; }

        .fee-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .charts-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 768px) { .charts-row { grid-template-columns: 1fr; } }

        .chart-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
        }
        .chart-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #1E1B4B;
            letter-spacing: -0.01em;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .chart-title span.dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            display: inline-block;
        }
        .chart-title span.dot.indigo  { background: #6366F1; }
        .chart-title span.dot.emerald { background: #10B981; }

        .table-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
        }
        .table-header-bar {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .table-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #1E1B4B;
        }
        .badge-new {
            font-size: 0.65rem;
            font-weight: 700;
            background: #EEF2FF;
            color: #6366F1;
            border-radius: 20px;
            padding: 2px 8px;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .dash-table { width: 100%; border-collapse: collapse; }
        .dash-table thead th {
            background: #F8FAFC;
            padding: .75rem 1.5rem;
            text-align: left;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #94A3B8;
        }
        .dash-table tbody td {
            padding: 1rem 1.5rem;
            font-size: .82rem;
            color: #334155;
            font-weight: 500;
            border-bottom: 1px solid #F1F5F9;
        }
        .dash-table tbody tr:last-child td { border-bottom: none; }
        .dash-table tbody tr:hover td { background: #FAFBFF; }

        .student-name {
            font-weight: 700;
            color: #1E1B4B;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366F1, #818CF8);
            color: #fff;
            font-size: .7rem;
            font-weight: 800;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .roll-badge {
            display: inline-block;
            background: #F1F5F9;
            color: #64748B;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: .75rem;
            font-weight: 600;
        }
        .class-chip {
            display: inline-block;
            background: #EEF2FF;
            color: #6366F1;
            border-radius: 6px;
            padding: 2px 10px;
            font-size: .75rem;
            font-weight: 600;
        }
        .date-text { color: #94A3B8; font-size: .78rem; }

        .empty-state {
            padding: 3rem;
            text-align: center;
            color: #94A3B8;
            font-size: .85rem;
        }
        
        .quick-actions {
            margin-bottom: 1.5rem;
        }
        .quick-actions-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #94A3B8;
            margin-bottom: 0.75rem;
        }
        .quick-actions-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-quick {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-quick:hover { transform: translateY(-1px); }
        .btn-quick-amber { background: #FFFBEB; border: 1px solid #FCD34D; color: #92400E; }
        .btn-quick-red { background: #FFF1F2; border: 1px solid #FECDD3; color: #991B1B; }
    </style>

    <div class="dash-root">
        <div style="max-width:1280px; margin:0 auto;">

            <p class="dash-heading">Overview</p>
            <p class="dash-subheading">Welcome back — here's what's happening today.</p>

            <!-- Stats Row 1 -->
            <div class="stat-grid">
                <div class="stat-card indigo">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <p class="stat-label">Total Students</p>
                    <p class="stat-value">{{ $totalStudents }}</p>
                </div>
                <div class="stat-card emerald">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </div>
                    <p class="stat-label">Total Classes</p>
                    <p class="stat-value">{{ $totalClasses }}</p>
                </div>
                <div class="stat-card amber">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <p class="stat-label">Active Students</p>
                    <p class="stat-value">{{ $activeStudents }}</p>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <p class="stat-label">Avg Marks</p>
                    <p class="stat-value">{{ number_format($avgMarks, 1) }}%</p>
                </div>
            </div>

            <!-- Stats Row 2 - Admissions -->
            <div class="stat-grid" style="margin-bottom: 1.5rem;">
                <div class="stat-card yellow-custom">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <p class="stat-label">Pending Admissions</p>
                    <p class="stat-value">{{ $pendingAdmissions ?? 0 }}</p>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="stat-label">Approved Admissions</p>
                    <p class="stat-value green-val">{{ $approvedAdmissions ?? 0 }}</p>
                </div>
            </div>

            <!-- Stats Row 3 (Fees) -->
            <div class="fee-strip">
                <div class="stat-card teal">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    </div>
                    <p class="stat-label">Total Fees</p>
                    <p class="stat-value" style="font-size:1.4rem;">Rs. {{ number_format($totalFees) }}</p>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <p class="stat-label">Collected</p>
                    <p class="stat-value green-val" style="font-size:1.4rem;">Rs. {{ number_format($collectedFees) }}</p>
                </div>
                <div class="stat-card rose">
                    <div class="stat-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <p class="stat-label">Pending</p>
                    <p class="stat-value red-val" style="font-size:1.4rem;">Rs. {{ number_format($pendingFees) }}</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <p class="quick-actions-label">Quick Actions</p>
                <div class="quick-actions-row">
                    <a href="{{ route('send.attendance.alert') }}" onclick="return confirm('Send attendance alerts?')" class="btn-quick btn-quick-amber">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        Send Attendance Alerts
                    </a>
                    <a href="{{ route('send.fee.reminder') }}" onclick="return confirm('Send fee reminders?')" class="btn-quick btn-quick-red">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        Send Fee Reminders
                    </a>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="charts-row">
                <div class="chart-card">
                    <p class="chart-title"><span class="dot indigo"></span>Students per Class</p>
                    <canvas id="classChart" height="200"></canvas>
                </div>
                <div class="chart-card">
                    <p class="chart-title"><span class="dot emerald"></span>Fee Collection Status</p>
                    <canvas id="feeChart" height="200"></canvas>
                </div>
            </div>

            <!-- Charts Row 2 - Attendance Trends -->
            <div class="charts-row">
                <div class="chart-card">
                    <p class="chart-title"><span class="dot indigo"></span>Monthly Attendance Trend</p>
                    <canvas id="attendanceTrendChart" height="200"></canvas>
                </div>
                <div class="chart-card">
                    <p class="chart-title"><span class="dot emerald"></span>Daily Attendance (Last 7 Days)</p>
                    <canvas id="dailyAttendanceChart" height="200"></canvas>
                </div>
            </div>

            <!-- Charts Row 3 - Fee Trend & Subject Performance -->
            <div class="charts-row">
                <div class="chart-card">
                    <p class="chart-title"><span class="dot indigo"></span>Fee Collection Trend</p>
                    <canvas id="feeTrendChart" height="200"></canvas>
                </div>
                <div class="chart-card">
                    <p class="chart-title"><span class="dot emerald"></span>Average Marks by Subject</p>
                    <canvas id="subjectPerformanceChart" height="200"></canvas>
                </div>
            </div>

            <!-- Recent Students Table -->
            <div class="table-card">
                <div class="table-header-bar">
                    <p class="table-title">Recent Students</p>
                    <span class="badge-new">Latest</span>
                </div>
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Roll No</th>
                            <th>Class</th>
                            <th>Admission Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $student)
                        <tr>
                            <td>
                                <span class="student-name">
                                    <span class="avatar">{{ strtoupper(substr($student->full_name, 0, 2)) }}</span>
                                    {{ $student->full_name }}
                                </span>
                            </td>
                            <td><span class="roll-badge">{{ $student->roll_no }}</span></td>
                            <td><span class="class-chip">{{ $student->class->class_name ?? 'N/A' }}</span></td>
                            <td><span class="date-text">{{ \Carbon\Carbon::parse($student->admission_date)->format('d M, Y') }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="empty-state">No students added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Data Variables -->
    <script>
        var classNames = {!! json_encode($classNames) !!};
        var studentCounts = {!! json_encode($studentCounts) !!};
        var feeCollected = {{ $feeCollected }};
        var feeUnpaid = {{ $feeUnpaid }};
        var feePartial = {{ $feePartial }};
        var attendanceMonths = {!! json_encode($attendanceMonths) !!};
        var attendancePercentages = {!! json_encode($attendancePercentages) !!};
        var dailyLabels = {!! json_encode($dailyLabels) !!};
        var dailyPresent = {!! json_encode($dailyPresent) !!};
        var dailyAbsent = {!! json_encode($dailyAbsent) !!};
        var feeMonths = {!! json_encode($feeMonths) !!};
        var feeMonthlyCollections = {!! json_encode($feeMonthlyCollections) !!};
        var subjectNames = {!! json_encode($subjectNames) !!};
        var subjectAverages = {!! json_encode($subjectAverages) !!};
    </script>

    <!-- Charts -->
    <script>
        new Chart(document.getElementById('classChart'), {
            type: 'bar',
            data: {
                labels: classNames,
                datasets: [{
                    label: 'Students',
                    data: studentCounts,
                    backgroundColor: ['#6366F1','#10B981','#F59E0B','#F43F5E','#8B5CF6','#06B6D4','#EC4899','#84CC16'],
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11 }, color: '#94A3B8' } },
                    y: { grid: { color: '#F1F5F9' }, ticks: { font: { family: 'Inter', size: 11 }, color: '#94A3B8' } }
                }
            }
        });

        new Chart(document.getElementById('feeChart'), {
            type: 'doughnut',
            data: {
                labels: ['Collected', 'Unpaid', 'Partial'],
                datasets: [{
                    data: [feeCollected, feeUnpaid, feePartial],
                    backgroundColor: ['#10B981', '#F43F5E', '#F59E0B'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { family: 'Inter', size: 12 }, padding: 16, color: '#475569' }
                    }
                }
            }
        });

        new Chart(document.getElementById('attendanceTrendChart'), {
            type: 'line',
            data: {
                labels: attendanceMonths,
                datasets: [{
                    label: 'Attendance %',
                    data: attendancePercentages,
                    borderColor: '#6366F1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#6366F1'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { min: 0, max: 100, grid: { color: '#F1F5F9' }, ticks: { color: '#94A3B8' } },
                    x: { grid: { display: false }, ticks: { color: '#94A3B8' } }
                }
            }
        });

        new Chart(document.getElementById('dailyAttendanceChart'), {
            type: 'bar',
            data: {
                labels: dailyLabels,
                datasets: [
                    { label: 'Present', data: dailyPresent, backgroundColor: '#10B981', borderRadius: 4 },
                    { label: 'Absent', data: dailyAbsent, backgroundColor: '#F43F5E', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    x: { stacked: true, grid: { display: false }, ticks: { color: '#94A3B8' } },
                    y: { stacked: true, grid: { color: '#F1F5F9' }, ticks: { color: '#94A3B8' } }
                },
                plugins: { legend: { labels: { color: '#475569', font: { family: 'Inter', size: 11 } } } }
            }
        });

        new Chart(document.getElementById('feeTrendChart'), {
            type: 'bar',
            data: {
                labels: feeMonths,
                datasets: [{
                    label: 'Fee Collected',
                    data: feeMonthlyCollections,
                    backgroundColor: '#8B5CF6',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#94A3B8' } },
                    y: { grid: { color: '#F1F5F9' }, ticks: { color: '#94A3B8' } }
                }
            }
        });

        new Chart(document.getElementById('subjectPerformanceChart'), {
            type: 'radar',
            data: {
                labels: subjectNames,
                datasets: [{
                    label: 'Avg Marks',
                    data: subjectAverages,
                    borderColor: '#F59E0B',
                    backgroundColor: 'rgba(245, 158, 11, 0.15)',
                    pointBackgroundColor: '#F59E0B',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    r: {
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 20, color: '#94A3B8', backdropColor: 'transparent' },
                        grid: { color: '#E2E8F0' },
                        pointLabels: { color: '#475569', font: { family: 'Inter', size: 10 } }
                    }
                }
            }
        });
    </script>
</x-app-layout>