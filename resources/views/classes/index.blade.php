<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .cls-root { font-family: 'Inter', sans-serif; }
        
        .cls-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;
        }
        .cls-title-section h2 { font-size: 1.25rem; font-weight: 800; color: #1E1B4B; letter-spacing: -.02em; margin: 0; }
        .cls-subtitle { font-size: .78rem; color: #94A3B8; margin-top: .2rem; }
        
        .cls-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.1rem; border-radius: 10px;
            font-size: .82rem; font-weight: 600; text-decoration: none;
            transition: all .2s; font-family: 'Inter', sans-serif;
        }
        .cls-btn-primary {
            background: #6366F1; color: #fff;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
        }
        .cls-btn-primary:hover { background: #4F46E5; transform: translateY(-1px); }
        
        .cls-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        
        .cls-alert {
            display: flex; align-items: center; gap: .6rem;
            padding: .85rem 1.25rem; border-radius: 12px; margin-bottom: 1rem;
            font-size: .84rem; font-weight: 500;
        }
        .cls-alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        
        .cls-table-wrap { overflow-x: auto; }
        .cls-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .cls-table thead th {
            background: #F8FAFC; padding: .85rem 1.25rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8; white-space: nowrap;
        }
        .cls-table tbody td {
            padding: .9rem 1.25rem; border-bottom: 1px solid #F1F5F9;
            color: #334155;
        }
        .cls-table tbody tr:hover td { background: #FAFBFF; }
        .cls-table tbody tr:last-child td { border-bottom: none; }
        
        .cls-name { font-weight: 700; color: #1E1B4B; }
        .cls-badge {
            display: inline-block; padding: .25rem .7rem; border-radius: 14px;
            font-size: .7rem; font-weight: 700;
        }
        .cls-badge-active { background: #D1FAE5; color: #065F46; }
        .cls-badge-inactive { background: #FEE2E2; color: #991B1B; }
        
        .cls-capacity-bar {
            display: flex; align-items: center; gap: .5rem; min-width: 140px;
        }
        .cls-capacity-track {
            width: 60px; height: 6px; background: #E2E8F0;
            border-radius: 3px; overflow: hidden;
        }
        .cls-capacity-fill { height: 100%; border-radius: 3px; }
        .cls-capacity-fill.green { background: #10B981; }
        .cls-capacity-fill.yellow { background: #F59E0B; }
        .cls-capacity-fill.red { background: #EF4444; }
        
        .cls-status-tag {
            font-size: .68rem; font-weight: 700; padding: 3px 8px; border-radius: 10px;
        }
        .cls-status-full { background: #FEE2E2; color: #991B1B; }
        .cls-status-filling { background: #FEF3C7; color: #92400E; }
        .cls-status-open { background: #D1FAE5; color: #065F46; }
        
        .cls-action-btn {
            font-size: .78rem; font-weight: 600; text-decoration: none;
            padding: .3rem .6rem; border-radius: 6px; transition: all .15s;
        }
        .cls-action-edit { color: #6366F1; }
        .cls-action-edit:hover { background: #EEF2FF; }
        .cls-action-del { color: #EF4444; background: none; border: none; cursor: pointer; font-family: 'Inter', sans-serif; }
        .cls-action-del:hover { background: #FEE2E2; border-radius: 6px; }
        
        .cls-empty { padding: 3rem 0; text-align: center; color: #94A3B8; }
        .cls-empty-icon { font-size: 2.5rem; margin-bottom: .5rem; }
        
        .cls-pagination { padding: .75rem 1.25rem; border-top: 1px solid #F1F5F9; }
    </style>

    <div class="cls-root" style="padding: 1.5rem;">
        <div style="max-width: 1200px; margin: 0 auto;">
            
            <!-- Header -->
            <div class="cls-header-bar">
                <div class="cls-title-section">
                    <h2>🏫 Classes</h2>
                    <p class="cls-subtitle">Manage your school classes and assignments</p>
                </div>
                <a href="{{ route('classes.create') }}" class="cls-btn cls-btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add New Class
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="cls-alert cls-alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table Card -->
            <div class="cls-card">
                <div class="cls-table-wrap">
                    <table class="cls-table">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Capacity</th>
                                <th>Students</th>
                                <th>Room</th>
                                <th>Teacher</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classes as $class)
                            @php
                                $studentCount = $class->students->count();
                                $capacityPercent = $class->capacity > 0 ? ($studentCount / $class->capacity) * 100 : 0;
                            @endphp
                            <tr>
                                <td><span class="cls-name">{{ $class->class_name }}</span></td>
                                <td>{{ $class->section ?? '—' }}</td>
                                <td>{{ $class->capacity }}</td>
                                <td>
                                    <div class="cls-capacity-bar">
                                        <span style="font-size:.8rem;font-weight:600;">{{ $studentCount }}/{{ $class->capacity }}</span>
                                        <div class="cls-capacity-track">
                                            <div class="cls-capacity-fill {{ $capacityPercent >= 100 ? 'red' : ($capacityPercent >= 80 ? 'yellow' : 'green') }}" style="width:{{ min($capacityPercent, 100) }}%;"></div>
                                        </div>
                                        <span class="cls-status-tag 
                                            {{ $capacityPercent >= 100 ? 'cls-status-full' : ($capacityPercent >= 80 ? 'cls-status-filling' : 'cls-status-open') }}">
                                            {{ $capacityPercent >= 100 ? 'Full' : ($capacityPercent >= 80 ? 'Filling' : 'Open') }}
                                        </span>
                                    </div>
                                </td>
                                <td>{{ $class->room_number ?? '—' }}</td>
                                <td>{{ $class->teacher->name ?? 'Not Assigned' }}</td>
                                <td>
                                    <span class="cls-badge {{ $class->status === 'active' ? 'cls-badge-active' : 'cls-badge-inactive' }}">
                                        {{ ucfirst($class->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:.4rem;">
                                        <a href="{{ route('classes.edit', $class) }}" class="cls-action-btn cls-action-edit">Edit</a>
                                        <form action="{{ route('classes.destroy', $class) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="cls-action-btn cls-action-del" onclick="return confirm('Delete this class?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8">
                                    <div class="cls-empty">
                                        <div class="cls-empty-icon">🏫</div>
                                        <p style="font-weight:600;">No classes found</p>
                                        <p style="font-size:.78rem;margin-top:.25rem;">Click "Add New Class" to create one</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($classes->count() > 0)
                    <div class="cls-pagination">{{ $classes->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>