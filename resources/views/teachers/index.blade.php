<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .tchr-root { font-family: 'Inter', sans-serif; }
        
        .tchr-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;
        }
        .tchr-title-section h2 { font-size: 1.25rem; font-weight: 800; color: #1E1B4B; letter-spacing: -.02em; margin: 0; }
        .tchr-subtitle { font-size: .78rem; color: #94A3B8; margin-top: .2rem; }
        
        .tchr-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.1rem; border-radius: 10px;
            font-size: .82rem; font-weight: 600; text-decoration: none;
            transition: all .2s; font-family: 'Inter', sans-serif;
        }
        .tchr-btn-primary { background: #6366F1; color: #fff; box-shadow: 0 2px 8px rgba(99,102,241,.25); }
        .tchr-btn-primary:hover { background: #4F46E5; transform: translateY(-1px); }
        
        .tchr-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        
        .tchr-alert {
            display: flex; align-items: center; gap: .6rem;
            padding: .85rem 1.25rem; border-radius: 12px; margin-bottom: 1rem;
            font-size: .84rem; font-weight: 500;
        }
        .tchr-alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        
        .tchr-table-wrap { overflow-x: auto; }
        .tchr-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .tchr-table thead th {
            background: #F8FAFC; padding: .85rem 1.25rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8; white-space: nowrap;
        }
        .tchr-table tbody td {
            padding: .9rem 1.25rem; border-bottom: 1px solid #F1F5F9; color: #334155;
        }
        .tchr-table tbody tr:hover td { background: #FAFBFF; }
        .tchr-table tbody tr:last-child td { border-bottom: none; }
        
        .tchr-name {
            font-weight: 700; color: #1E1B4B;
            display: flex; align-items: center; gap: .6rem;
        }
        .tchr-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; font-size: .7rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        
        .tchr-badge {
            display: inline-block; padding: .25rem .7rem; border-radius: 14px;
            font-size: .7rem; font-weight: 700;
        }
        .tchr-badge-active { background: #D1FAE5; color: #065F46; }
        .tchr-badge-inactive { background: #FEE2E2; color: #991B1B; }
        
        .tchr-actions { display: flex; gap: .4rem; }
        .tchr-action-btn {
            font-size: .75rem; font-weight: 600; text-decoration: none;
            padding: .3rem .6rem; border-radius: 6px; transition: all .15s;
        }
        .tchr-action-edit { color: #6366F1; }
        .tchr-action-edit:hover { background: #EEF2FF; }
        .tchr-action-del { color: #EF4444; background: none; border: none; cursor: pointer; font-family: 'Inter', sans-serif; }
        .tchr-action-del:hover { background: #FEE2E2; border-radius: 6px; }
        
        .tchr-empty { padding: 3rem 0; text-align: center; color: #94A3B8; }
        .tchr-empty-icon { font-size: 2.5rem; margin-bottom: .5rem; }
        
        .tchr-pagination { padding: .75rem 1.25rem; border-top: 1px solid #F1F5F9; }
    </style>

    <div class="tchr-root" style="padding: 1.5rem;">
        <div style="max-width: 100%; margin: 0 auto;">
            
            <!-- Header -->
            <div class="tchr-header-bar">
                <div class="tchr-title-section">
                    <h2>👨‍🏫 Teachers</h2>
                    <p class="tchr-subtitle">Manage teaching staff and their profiles</p>
                </div>
                <a href="{{ route('teachers.create') }}" class="tchr-btn tchr-btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Teacher
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="tchr-alert tchr-alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table Card -->
            <div class="tchr-card">
                <div class="tchr-table-wrap">
                    <table class="tchr-table">
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teachers as $teacher)
                            <tr>
                                <td>
                                    <span class="tchr-name">
                                        <span class="tchr-avatar">{{ strtoupper(substr($teacher->name, 0, 2)) }}</span>
                                        {{ $teacher->name }}
                                    </span>
                                </td>
                                <td>{{ $teacher->email }}</td>
                                <td>{{ $teacher->phone ?? '—' }}</td>
                                <td>
                                    <span class="tchr-badge {{ $teacher->status === 'active' ? 'tchr-badge-active' : 'tchr-badge-inactive' }}">
                                        {{ ucfirst($teacher->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tchr-actions">
                                        <a href="{{ route('teachers.edit', $teacher) }}" class="tchr-action-btn tchr-action-edit">✏️ Edit</a>
                                        <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="tchr-action-btn tchr-action-del" onclick="return confirm('Delete this teacher?')">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="tchr-empty">
                                        <div class="tchr-empty-icon">👨‍🏫</div>
                                        <p style="font-weight:600;">No teachers found</p>
                                        <p style="font-size:.78rem;margin-top:.25rem;">Click "Add Teacher" to add one</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($teachers->count() > 0)
                    <div class="tchr-pagination">{{ $teachers->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>