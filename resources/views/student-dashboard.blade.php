<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .sd-root {
            font-family: 'Inter', sans-serif;
            background: #F0F2FA;
            min-height: 100vh;
            padding: 2rem 1.5rem;
        }
        .sd-inner { max-width: 1100px; margin: 0 auto; }
        
        .sd-welcome {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: white;
            padding: 1.5rem 2rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
        }
        .sd-welcome h2 { font-size: 1.3rem; font-weight: 800; margin: 0; }
        .sd-welcome p { font-size: .85rem; opacity: .85; margin-top: .3rem; }
        
        .sd-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .sd-stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
            border-left: 4px solid;
        }
        .sd-stat-card.blue { border-color: #6366F1; }
        .sd-stat-card.green { border-color: #10B981; }
        .sd-stat-card.amber { border-color: #F59E0B; }
        .sd-stat-card.red { border-color: #EF4444; }
        
        .sd-stat-label { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; }
        .sd-stat-value { font-size: 1.5rem; font-weight: 800; color: #1E1B4B; margin-top: .25rem; }
        .sd-stat-sub { font-size: .7rem; color: #94A3B8; margin-top: .2rem; }
        
        .sd-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 768px) { .sd-grid-2 { grid-template-columns: 1fr; } }
        
        .sd-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .sd-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #F1F5F9;
            font-weight: 700;
            font-size: .85rem;
            color: #1E1B4B;
        }
        .sd-card-body { padding: 1rem 1.25rem; }
        
        .sd-table { width: 100%; border-collapse: collapse; font-size: .78rem; }
        .sd-table th { background: #F8FAFC; padding: .6rem .8rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; color: #94A3B8; letter-spacing: .05em; }
        .sd-table td { padding: .6rem .8rem; border-bottom: 1px solid #F1F5F9; color: #334155; }
        
        .badge { padding: 3px 8px; border-radius: 12px; font-size: .65rem; font-weight: 700; }
        .badge-green { background: #ECFDF5; color: #059669; }
        .badge-red { background: #FEF2F2; color: #DC2626; }
        .badge-yellow { background: #FFFBEB; color: #D97706; }
        .badge-blue { background: #EEF2FF; color: #6366F1; }
        
        .progress-bar {
            height: 8px;
            background: #E2E8F0;
            border-radius: 4px;
            overflow: hidden;
            margin-top: .5rem;
        }
        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width .5s;
        }
        .progress-fill.green { background: #10B981; }
        .progress-fill.red { background: #EF4444; }
        
        .timetable-item {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .timetable-item:last-child { border-bottom: none; }
        .tt-time {
            background: #EEF2FF;
            color: #6366F1;
            font-size: .7rem;
            font-weight: 700;
            padding: .25rem .5rem;
            border-radius: 6px;
            white-space: nowrap;
        }
        .tt-subject { font-weight: 600; font-size: .8rem; color: #1E1B4B; }
        .tt-teacher { font-size: .7rem; color: #94A3B8; }
    </style>

    <div class="sd-root">
        <div class="sd-inner">
            
            @if(!$student)
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                    No student profile linked. Contact admin.
                </div>
            @else
            <!-- Welcome -->
            <div class="sd-welcome">
                <h2>Welcome, {{ $student->full_name }}! 👋</h2>
                <p>Roll No: {{ $student->roll_no }} | Class: {{ $student->class->class_name ?? 'N/A' }}</p>
            </div>

            <!-- Stats -->
            <div class="sd-stats">
                <div class="sd-stat-card blue">
                    <p class="sd-stat-label">Attendance</p>
                    <p class="sd-stat-value">{{ $attendancePercent }}%</p>
                    <p class="sd-stat-sub">{{ $presentDays }}/{{ $totalDays }} days present</p>
                    <div class="progress-bar"><div class="progress-fill green" style="width:{{ $attendancePercent }}%"></div></div>
                </div>
                <div class="sd-stat-card green">
                    <p class="sd-stat-label">Total Fees</p>
                    <p class="sd-stat-value">Rs. {{ number_format($totalFee) }}</p>
                    <p class="sd-stat-sub">Paid: Rs. {{ number_format($paidFee) }}</p>
                </div>
                <div class="sd-stat-card amber">
                    <p class="sd-stat-label">This Month</p>
                    <p class="sd-stat-value">{{ $thisMonthPresent }}/{{ $thisMonth }}</p>
                    <p class="sd-stat-sub">days present</p>
                </div>
                <div class="sd-stat-card {{ $totalFee > $paidFee ? 'red' : 'green' }}">
                    <p class="sd-stat-label">Fee Due</p>
                    <p class="sd-stat-value">Rs. {{ number_format($totalFee - $paidFee) }}</p>
                    <p class="sd-stat-sub">{{ $totalFee > $paidFee ? 'Pending' : 'All Clear ✅' }}</p>
                </div>
            </div>

            <div class="sd-grid-2">
                <!-- Today's Timetable -->
                <div class="sd-card">
                    <div class="sd-card-header">📅 Today's Schedule ({{ ucfirst($today) }})</div>
                    <div class="sd-card-body">
                        @forelse($timetable as $tt)
                        <div class="timetable-item">
                            <span class="tt-time">{{ $tt->start_time }} - {{ $tt->end_time }}</span>
                            <div>
                                <div class="tt-subject">{{ $tt->subject->subject_name ?? 'N/A' }}</div>
                                <div class="tt-teacher">{{ $tt->teacher->name ?? 'N/A' }} | Room: {{ $tt->room_number ?? 'N/A' }}</div>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-400 text-sm text-center py-4">No classes today 🎉</p>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Results -->
                <div class="sd-card">
                    <div class="sd-card-header">📝 Recent Results</div>
                    <div class="sd-card-body">
                        <table class="sd-table">
                            <thead><tr><th>Subject</th><th>Marks</th><th>Grade</th></tr></thead>
                            <tbody>
                                @forelse($results->take(5) as $r)
                                <tr>
                                    <td>{{ $r->subject->subject_name ?? 'N/A' }}</td>
                                    <td>{{ $r->marks_obtained }}/{{ $r->total_marks }}</td>
                                    <td><span class="badge badge-blue">{{ $r->grade }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-gray-400">No results yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Full Week Timetable -->
            <div class="sd-card" style="margin-bottom: 1.5rem;">
                <div class="sd-card-header">📅 Full Week Timetable</div>
                <div class="sd-card-body">
                    @php $days = ['monday','tuesday','wednesday','thursday','friday','saturday']; @endphp
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                        @foreach($days as $day)
                        <div style="background: {{ strtolower($today) == $day ? '#EEF2FF' : '#F8FAFC' }}; border-radius: 10px; padding: .75rem; border: 1.5px solid {{ strtolower($today) == $day ? '#6366F1' : '#E2E8F0' }};">
                            <h4 style="font-size: .75rem; font-weight: 700; color: {{ strtolower($today) == $day ? '#6366F1' : '#64748B' }}; text-transform: capitalize; margin-bottom: .5rem;">
                                {{ $day }}
                                @if(strtolower($today) == $day) <span style="font-size: .6rem; background: #6366F1; color: #fff; padding: 1px 6px; border-radius: 8px;">Today</span> @endif
                            </h4>
                            @if(isset($weekTimetable[$day]))
                                @foreach($weekTimetable[$day] as $tt)
                                <div style="font-size: .7rem; padding: .35rem 0; border-bottom: 1px solid #E2E8F0;">
                                    <div style="font-weight: 600; color: #1E1B4B;">{{ $tt->subject->subject_name ?? 'N/A' }}</div>
                                    <div style="color: #94A3B8;">{{ $tt->start_time }} - {{ $tt->end_time }}</div>
                                    <div style="color: #64748B; font-size: .65rem;">{{ $tt->teacher->name ?? 'N/A' }}</div>
                                </div>
                                @endforeach
                            @else
                                <p style="font-size: .7rem; color: #94A3B8; text-align: center; padding: .5rem 0;">No classes</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Fee Details -->
            <div class="sd-card">
                <div class="sd-card-header">💰 Fee Details</div>
                <div class="sd-card-body">
                    <table class="sd-table">
                        <thead><tr><th>Fee Type</th><th>Amount</th><th>Paid</th><th>Due</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($fees as $fee)
                            <tr>
                                <td>{{ $fee->fee_type }}</td>
                                <td>Rs. {{ number_format($fee->amount) }}</td>
                                <td>Rs. {{ number_format($fee->paid_amount) }}</td>
                                <td>Rs. {{ number_format($fee->amount - $fee->paid_amount) }}</td>
                                <td>
                                    <span class="badge {{ $fee->status == 'paid' ? 'badge-green' : ($fee->status == 'partial' ? 'badge-yellow' : 'badge-red') }}">
                                        {{ ucfirst($fee->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-gray-400">No fee records</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>