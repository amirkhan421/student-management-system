<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .att-root { font-family: 'Inter', sans-serif; }
        
        .att-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;
        }
        .att-title-section h2 { font-size: 1.25rem; font-weight: 800; color: #1E1B4B; letter-spacing: -.02em; margin: 0; }
        .att-subtitle { font-size: .78rem; color: #94A3B8; margin-top: .2rem; }
        
        .att-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.1rem; border-radius: 10px;
            font-size: .82rem; font-weight: 600; text-decoration: none;
            transition: all .2s; font-family: 'Inter', sans-serif;
        }
        .att-btn-primary { background: #6366F1; color: #fff; box-shadow: 0 2px 8px rgba(99,102,241,.25); }
        .att-btn-primary:hover { background: #4F46E5; transform: translateY(-1px); }
        
        .att-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            margin-bottom: 1.25rem; overflow: hidden;
        }
        .att-filter-body { padding: 1.25rem 1.5rem; }
        .att-filter-row { display: flex; gap: .75rem; flex-wrap: wrap; align-items: end; }
        .att-select, .att-date {
            padding: .6rem 1rem; border: 1.5px solid #E2E8F0;
            border-radius: 10px; font-size: .82rem; background: #F8FAFC;
            font-family: 'Inter', sans-serif; color: #334155; min-width: 160px;
            transition: all .2s;
        }
        .att-select:focus, .att-date:focus { outline: none; border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.08); }
        .att-btn-filter {
            padding: .6rem 1.2rem; background: #6366F1; color: #fff;
            border: none; border-radius: 10px; font-size: .82rem; font-weight: 600;
            cursor: pointer; font-family: 'Inter', sans-serif;
            display: inline-flex; align-items: center; gap: .35rem; transition: all .2s;
        }
        .att-btn-filter:hover { background: #4F46E5; }
        
        .att-alert {
            display: flex; align-items: center; gap: .6rem;
            padding: .85rem 1.25rem; border-radius: 12px; margin-bottom: 1rem;
            font-size: .84rem; font-weight: 500;
        }
        .att-alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        
        .att-table-wrap { overflow-x: auto; }
        .att-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .att-table thead th {
            background: #F8FAFC; padding: .85rem 1.25rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8; white-space: nowrap;
        }
        .att-table tbody td {
            padding: .9rem 1.25rem; border-bottom: 1px solid #F1F5F9; color: #334155;
        }
        .att-table tbody tr:hover td { background: #FAFBFF; }
        .att-table tbody tr:last-child td { border-bottom: none; }
        
        .att-name {
            font-weight: 700; color: #1E1B4B;
            display: flex; align-items: center; gap: .5rem;
        }
        .att-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; font-size: .65rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        
        .att-badge {
            display: inline-block; padding: .3rem .8rem; border-radius: 14px;
            font-size: .7rem; font-weight: 700;
        }
        .att-badge-present { background: #D1FAE5; color: #065F46; }
        .att-badge-absent { background: #FEE2E2; color: #991B1B; }
        .att-badge-late { background: #FEF3C7; color: #92400E; }
        
        .att-empty { padding: 3rem 0; text-align: center; color: #94A3B8; }
        .att-empty-icon { font-size: 2.5rem; margin-bottom: .5rem; }
        
        .att-pagination { padding: .75rem 1.25rem; border-top: 1px solid #F1F5F9; }
    </style>

    <div class="att-root" style="padding: 1.5rem;">
        <div style="max-width: 100%; margin: 0 auto;">
            
            <!-- Header -->
            <div class="att-header-bar">
                <div class="att-title-section">
                    <h2>📋 Attendance</h2>
                    <p class="att-subtitle">View and manage daily attendance records</p>
                </div>
                <a href="{{ route('attendance.create') }}" class="att-btn att-btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Mark Attendance
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="att-alert att-alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Card -->
            <div class="att-card">
                <div class="att-filter-body">
                    <form method="GET" action="{{ route('attendance.index') }}">
                        <div class="att-filter-row">
                            <select name="class_id" class="att-select">
                                <option value="">🏫 All Classes</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                            <input type="date" name="date" value="{{ request('date') }}" class="att-date">
                            <button type="submit" class="att-btn-filter">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                                Filter
                            </button>
                            @if(request('class_id') || request('date'))
                                <a href="{{ route('attendance.index') }}" style="font-size:.78rem;color:#6366F1;text-decoration:none;font-weight:600;padding:.6rem 0;">Clear</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Card -->
            <div class="att-card">
                <div class="att-table-wrap">
                    <table class="att-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                            <tr>
                                <td>
                                    <span class="att-name">
                                        <span class="att-avatar">{{ strtoupper(substr($attendance->student->first_name ?? '?', 0, 2)) }}</span>
                                        {{ $attendance->student->full_name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $attendance->class->class_name ?? 'N/A' }}</td>
                                <td>{{ $attendance->date }}</td>
                                <td>
                                    <span class="att-badge 
                                        {{ $attendance->status === 'present' ? 'att-badge-present' : 
                                           ($attendance->status === 'late' ? 'att-badge-late' : 'att-badge-absent') }}">
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <div class="att-empty">
                                        <div class="att-empty-icon">📋</div>
                                        <p style="font-weight:600;">No attendance records</p>
                                        <p style="font-size:.78rem;margin-top:.25rem;">Mark attendance to see records here</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($attendances->count() > 0)
                    <div class="att-pagination">{{ $attendances->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>