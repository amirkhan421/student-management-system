<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .sub-root { font-family: 'Inter', sans-serif; }
        
        .sub-header-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;
        }
        .sub-title-section h2 { font-size: 1.25rem; font-weight: 800; color: #1E1B4B; letter-spacing: -.02em; margin: 0; }
        .sub-subtitle { font-size: .78rem; color: #94A3B8; margin-top: .2rem; }
        
        .sub-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.1rem; border-radius: 10px;
            font-size: .82rem; font-weight: 600; text-decoration: none;
            transition: all .2s; font-family: 'Inter', sans-serif;
        }
        .sub-btn-primary { background: #6366F1; color: #fff; box-shadow: 0 2px 8px rgba(99,102,241,.25); }
        .sub-btn-primary:hover { background: #4F46E5; transform: translateY(-1px); }
        
        .sub-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        
        .sub-alert {
            display: flex; align-items: center; gap: .6rem;
            padding: .85rem 1.25rem; border-radius: 12px; margin-bottom: 1rem;
            font-size: .84rem; font-weight: 500;
        }
        .sub-alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
        
        .sub-table-wrap { overflow-x: auto; }
        .sub-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .sub-table thead th {
            background: #F8FAFC; padding: .85rem 1.25rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8; white-space: nowrap;
        }
        .sub-table tbody td {
            padding: .9rem 1.25rem; border-bottom: 1px solid #F1F5F9; color: #334155;
        }
        .sub-table tbody tr:hover td { background: #FAFBFF; }
        .sub-table tbody tr:last-child td { border-bottom: none; }
        
        .sub-name { font-weight: 700; color: #1E1B4B; }
        .sub-code {
            display: inline-block; background: #EEF2FF; color: #6366F1;
            padding: .2rem .6rem; border-radius: 6px; font-size: .75rem; font-weight: 700;
            letter-spacing: .04em;
        }
        .sub-desc { color: #64748B; font-size: .8rem; max-width: 300px; }
        
        .sub-actions { display: flex; gap: .4rem; }
        .sub-action-btn {
            font-size: .75rem; font-weight: 600; text-decoration: none;
            padding: .3rem .6rem; border-radius: 6px; transition: all .15s;
        }
        .sub-action-edit { color: #6366F1; }
        .sub-action-edit:hover { background: #EEF2FF; }
        .sub-action-del { color: #EF4444; background: none; border: none; cursor: pointer; font-family: 'Inter', sans-serif; }
        .sub-action-del:hover { background: #FEE2E2; border-radius: 6px; }
        
        .sub-empty { padding: 3rem 0; text-align: center; color: #94A3B8; }
        .sub-empty-icon { font-size: 2.5rem; margin-bottom: .5rem; }
        
        .sub-pagination { padding: .75rem 1.25rem; border-top: 1px solid #F1F5F9; }
    </style>

    <div class="sub-root" style="padding: 0%;">
        <div style="max-width: 100%; margin: 0 auto;">
            
            <!-- Header -->
            <div class="sub-header-bar">
                <div class="sub-title-section">
                    <h2>📚 Subjects</h2>
                    <p class="sub-subtitle">Manage curriculum subjects and their codes</p>
                </div>
                <a href="{{ route('subjects.create') }}" class="sub-btn sub-btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Subject
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="sub-alert sub-alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Table Card -->
            <div class="sub-card">
                <div class="sub-table-wrap">
                    <table class="sub-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Code</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subjects as $subject)
                            <tr>
                                <td><span class="sub-name">{{ $subject->subject_name }}</span></td>
                                <td><span class="sub-code">{{ $subject->subject_code }}</span></td>
                                <td><span class="sub-desc">{{ $subject->description ?? '—' }}</span></td>
                                <td>
                                    <div class="sub-actions">
                                        <a href="{{ route('subjects.edit', $subject) }}" class="sub-action-btn sub-action-edit">✏️ Edit</a>
                                        <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="sub-action-btn sub-action-del" onclick="return confirm('Delete this subject?')">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <div class="sub-empty">
                                        <div class="sub-empty-icon">📚</div>
                                        <p style="font-weight:600;">No subjects found</p>
                                        <p style="font-size:.78rem;margin-top:.25rem;">Click "Add Subject" to create one</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($subjects->count() > 0)
                    <div class="sub-pagination">{{ $subjects->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>