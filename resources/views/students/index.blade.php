<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .st-root { font-family: 'Inter', sans-serif; }
        
        .st-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;
        }
        .st-title-section h2 { font-size: 1.25rem; font-weight: 800; color: #1E1B4B; letter-spacing: -.02em; margin: 0; }
        .st-subtitle { font-size: .78rem; color: #94A3B8; margin-top: .2rem; }
        
        .st-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.1rem; border-radius: 10px;
            font-size: .82rem; font-weight: 600; text-decoration: none;
            transition: all .2s; font-family: 'Inter', sans-serif;
        }
        .st-btn-primary { background: #6366F1; color: #fff; box-shadow: 0 2px 8px rgba(99,102,241,.25); }
        .st-btn-primary:hover { background: #4F46E5; transform: translateY(-1px); }
        
        .st-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            margin-bottom: 1.25rem; overflow: hidden;
        }
        .st-filter-body { padding: 1.25rem 1.5rem; }
        .st-filter-row { display: flex; gap: .75rem; flex-wrap: wrap; align-items: end; }
        .st-search {
            flex: 1; min-width: 200px;
            padding: .6rem 1rem; border: 1.5px solid #E2E8F0;
            border-radius: 10px; font-size: .82rem; background: #F8FAFC;
            font-family: 'Inter', sans-serif; color: #334155;
            transition: all .2s;
        }
        .st-search:focus { outline: none; border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.08); }
        .st-search::placeholder { color: #CBD5E1; }
        .st-select {
            padding: .6rem 1rem; border: 1.5px solid #E2E8F0;
            border-radius: 10px; font-size: .82rem; background: #F8FAFC;
            font-family: 'Inter', sans-serif; color: #334155; min-width: 160px;
            transition: all .2s;
        }
        .st-select:focus { outline: none; border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.08); }
        .st-btn-filter {
            padding: .6rem 1.2rem; background: #6366F1; color: #fff;
            border: none; border-radius: 10px; font-size: .82rem; font-weight: 600;
            cursor: pointer; font-family: 'Inter', sans-serif;
            display: inline-flex; align-items: center; gap: .35rem; transition: all .2s;
        }
        .st-btn-filter:hover { background: #4F46E5; }
        
        .st-alert {
            display: flex; align-items: center; gap: .6rem;
            padding: .85rem 1.25rem; border-radius: 12px; margin-bottom: 1rem;
            font-size: .84rem; font-weight: 500;
        }
        .st-alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        
        .st-table-wrap { overflow-x: auto; }
        .st-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .st-table thead th {
            background: #F8FAFC; padding: .85rem 1.1rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8; white-space: nowrap;
        }
        .st-table tbody td {
            padding: .8rem 1.1rem; border-bottom: 1px solid #F1F5F9; color: #334155;
        }
        .st-table tbody tr:hover td { background: #FAFBFF; }
        .st-table tbody tr:last-child td { border-bottom: none; }
        
        .st-photo {
            width: 36px; height: 36px; border-radius: 50%; object-fit: cover;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .7rem; font-weight: 700;
        }
        .st-name { font-weight: 700; color: #1E1B4B; }
        .st-roll { color: #64748B; font-size: .8rem; }
        
        .st-badge {
            display: inline-block; padding: .25rem .7rem; border-radius: 14px;
            font-size: .7rem; font-weight: 700;
        }
        .st-badge-active { background: #D1FAE5; color: #065F46; }
        .st-badge-inactive { background: #FEE2E2; color: #991B1B; }
        .st-badge-graduated { background: #DBEAFE; color: #1E40AF; }
        
        .st-actions { display: flex; gap: .3rem; flex-wrap: wrap; }
        .st-action-btn {
            font-size: .72rem; font-weight: 600; text-decoration: none;
            padding: .25rem .55rem; border-radius: 6px; transition: all .15s;
            white-space: nowrap;
        }
        .st-action-idcard { color: #059669; }
        .st-action-idcard:hover { background: #ECFDF5; }
        .st-action-edit { color: #6366F1; }
        .st-action-edit:hover { background: #EEF2FF; }
        .st-action-del { color: #EF4444; background: none; border: none; cursor: pointer; font-family: 'Inter', sans-serif; }
        .st-action-del:hover { background: #FEE2E2; }
        
        .st-empty { padding: 3rem 0; text-align: center; color: #94A3B8; }
        .st-empty-icon { font-size: 2.5rem; margin-bottom: .5rem; }
        
        .st-pagination { padding: .75rem 1.25rem; border-top: 1px solid #F1F5F9; }
    </style>

    <div class="st-root" style="padding: 1.5rem;">
        <div style="max-width: 100%; margin: 0 auto;">
            
            <!-- Header -->
            <div class="st-header-bar">
                <div class="st-title-section">
                    <h2>👨‍🎓 Students</h2>
                    <p class="st-subtitle">Manage all enrolled students and their information</p>
                </div>
                <a href="{{ route('students.create') }}" class="st-btn st-btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add New Student
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="st-alert st-alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Card -->
            <div class="st-card">
                <div class="st-filter-body">
                    <form method="GET" action="{{ route('students.index') }}">
                        <div class="st-filter-row">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   class="st-search" placeholder="🔍 Search by name, roll no, email...">
                            <select name="class_id" class="st-select">
                                <option value="">🏫 All Classes</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="st-btn-filter">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                                Filter
                            </button>
                            @if(request('search') || request('class_id'))
                                <a href="{{ route('students.index') }}" style="font-size:.78rem;color:#6366F1;text-decoration:none;font-weight:600;padding:.6rem 0;">Clear</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Card -->
            <div class="st-card">
                <div class="st-table-wrap">
                    <table class="st-table">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Roll No</th>
                                <th>Class</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                            <tr>
                                <td>
                                    @if($student->photo)
                                        <img src="{{ asset('storage/'.$student->photo) }}" class="st-photo">
                                    @else
                                        <div class="st-photo">{{ strtoupper(substr($student->first_name, 0, 2)) }}</div>
                                    @endif
                                </td>
                                <td><span class="st-name">{{ $student->full_name }}</span></td>
                                <td><span class="st-roll">{{ $student->roll_no }}</span></td>
                                <td>{{ $student->class->class_name ?? '—' }}</td>
                                <td style="font-size:.8rem;">{{ $student->email }}</td>
                                <td>
                                    <span class="st-badge 
                                        {{ $student->status === 'active' ? 'st-badge-active' : 
                                           ($student->status === 'graduated' ? 'st-badge-graduated' : 'st-badge-inactive') }}">
                                        {{ ucfirst($student->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="st-actions">
                                        <a href="{{ route('students.id-card', $student) }}" class="st-action-btn st-action-idcard">🪪 ID</a>
                                        <a href="{{ route('students.edit', $student) }}" class="st-action-btn st-action-edit">✏️ Edit</a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="st-action-btn st-action-del" onclick="return confirm('Delete this student?')">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">
                                    <div class="st-empty">
                                        <div class="st-empty-icon">👨‍🎓</div>
                                        <p style="font-weight:600;">No students found</p>
                                        <p style="font-size:.78rem;margin-top:.25rem;">Click "Add New Student" to enroll one</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($students->count() > 0)
                    <div class="st-pagination">{{ $students->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>