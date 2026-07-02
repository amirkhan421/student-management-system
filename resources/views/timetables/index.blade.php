<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem;">
            <h2 style="font-size: 1.05rem; font-weight: 700; color: #1E1B4B;">Timetable</h2>
            <a href="{{ route('timetables.create') }}" style="display: inline-flex; align-items: center; gap: .35rem; background: #6366F1; color: #fff; padding: .45rem .9rem; border-radius: 8px; font-size: .78rem; font-weight: 600; text-decoration: none;">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Entry
            </a>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        .tt-root { font-family:'Inter',sans-serif; padding:0; }
        .tt-inner { max-width:1100px; margin:0 auto; }

        .tt-success {
            background:#ECFDF5; border-left:4px solid #10B981; color:#065F46;
            border-radius:8px; padding:.75rem 1rem; font-size:.85rem; font-weight:500;
            margin-bottom:1rem; display:flex; align-items:center; gap:.5rem;
        }

        .filter-card {
            background:#fff; border-radius:14px;
            box-shadow:0 1px 3px rgba(0,0,0,.04); padding:1rem 1.25rem; margin-bottom:1.25rem;
            display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;
        }
        .filter-label { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#94A3B8; }
        .filter-select {
            background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:8px;
            padding:.55rem .85rem; font-size:.82rem; font-family:'Inter',sans-serif; font-weight:500; color:#1E293B;
            outline:none; min-width:180px;
        }
        .filter-select:focus { border-color:#6366F1; }
        .filter-btn {
            display:inline-flex; align-items:center; gap:.35rem;
            background:#6366F1; color:#fff; font-size:.8rem; font-weight:600;
            border:none; border-radius:8px; padding:.55rem 1rem;
            cursor:pointer; font-family:'Inter',sans-serif;
        }

        .day-block { margin-bottom:1.25rem; }
        .day-header { display:flex; align-items:center; gap:.6rem; margin-bottom:.65rem; }
        .day-pill {
            background:#6366F1; color:#fff; font-size:.7rem; font-weight:700;
            text-transform:capitalize; letter-spacing:.04em; padding:.3rem .75rem; border-radius:20px;
        }
        .day-line { flex:1; height:1px; background:#E2E8F0; }
        .day-count { font-size:.7rem; font-weight:600; color:#94A3B8; }

        .tt-card {
            background:#fff; border-radius:14px;
            box-shadow:0 1px 3px rgba(0,0,0,.04); overflow:hidden;
        }
        .tt-table { width:100%; border-collapse:collapse; font-size:.82rem; }
        .tt-table thead th {
            background:#F8FAFC; padding:.65rem 1rem; text-align:left;
            font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#94A3B8;
        }
        .tt-table tbody td {
            padding:.75rem 1rem; color:#334155; border-bottom:1px solid #F1F5F9;
        }
        .tt-table tbody tr:hover td { background:#FAFBFF; }
        .subject-name { font-weight:700; color:#1E1B4B; }
        .time-badge {
            display:inline-flex; align-items:center; gap:.3rem;
            background:#EEF2FF; color:#6366F1; border-radius:6px; padding:3px 8px; font-size:.75rem; font-weight:600;
        }
        .room-chip {
            display:inline-block; background:#F1F5F9; color:#64748B;
            border-radius:6px; padding:2px 8px; font-size:.73rem; font-weight:600;
        }
        .btn-delete {
            color:#EF4444; font-weight:600; font-size:.75rem; background:none; border:none; cursor:pointer;
        }
        .btn-delete:hover { color:#DC2626; }

        .tt-empty, .tt-prompt {
            background:#fff; border-radius:14px;
            box-shadow:0 1px 3px rgba(0,0,0,.04); padding:3rem; text-align:center;
        }
        .tt-empty-icon, .tt-prompt-icon {
            width:48px; height:48px; border-radius:12px; background:#EEF2FF; color:#6366F1;
            display:flex; align-items:center; justify-content:center; margin:0 auto .75rem;
        }
        .tt-empty-icon svg, .tt-prompt-icon svg { width:22px; height:22px; }
        .tt-empty-title { font-size:.9rem; font-weight:700; color:#1E1B4B; margin-bottom:.25rem; }
        .tt-empty-sub, .tt-prompt-text { font-size:.8rem; color:#94A3B8; }
    </style>

    <div style="padding:1.5rem;">
        <div class="tt-inner">

            @if(session('success'))
                <div class="tt-success">
                    <svg width="16" height="16" fill="none" stroke="#10B981" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="filter-card">
                <span class="filter-label">Class</span>
                <form method="GET" action="{{ route('timetables.index') }}" style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
                    <select name="class_id" class="filter-select">
                        <option value="">— Select a Class —</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->class_name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="filter-btn">View Timetable</button>
                </form>
            </div>

            @if($classId && $timetables->count() > 0)
                @php $days = ['monday','tuesday','wednesday','thursday','friday','saturday']; @endphp
                @foreach($days as $day)
                    @if(isset($timetables[$day]))
                    <div class="day-block">
                        <div class="day-header">
                            <span class="day-pill">{{ $day }}</span>
                            <span class="day-line"></span>
                            <span class="day-count">{{ count($timetables[$day]) }} period(s)</span>
                        </div>
                        <div class="tt-card">
                            <table class="tt-table">
                                <thead><tr><th>Subject</th><th>Teacher</th><th>Time</th><th>Room</th><th></th></tr></thead>
                                <tbody>
                                    @foreach($timetables[$day] as $tt)
                                    <tr>
                                        <td><span class="subject-name">{{ $tt->subject->subject_name ?? 'N/A' }}</span></td>
                                        <td>{{ $tt->teacher->name ?? '—' }}</td>
                                        <td><span class="time-badge">🕐 {{ \Carbon\Carbon::parse($tt->start_time)->format('h:i A') }} — {{ \Carbon\Carbon::parse($tt->end_time)->format('h:i A') }}</span></td>
                                        <td>@if($tt->room_number)<span class="room-chip">{{ $tt->room_number }}</span>@else<span style="color:#CBD5E1;">—</span>@endif</td>
                                        <td>
                                            <form action="{{ route('timetables.destroy', $tt) }}" method="POST" onsubmit="return confirm('Delete?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-delete">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                @endforeach
            @elseif($classId)
                <div class="tt-empty">
                    <div class="tt-empty-icon"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/></svg></div>
                    <p class="tt-empty-title">No entries found</p>
                    <p class="tt-empty-sub">This class has no timetable yet. <a href="{{ route('timetables.create') }}" style="color:#6366F1;font-weight:600;">Add one →</a></p>
                </div>
            @else
                <div class="tt-prompt">
                    <div class="tt-prompt-icon"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/></svg></div>
                    <p class="tt-prompt-text">Select a class above to view its timetable.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>