<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .adlist-root { font-family: 'Inter', sans-serif; padding: 0%; }
        
        .adlist-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 768px) { .adlist-stats { grid-template-columns: repeat(2, 1fr); } }
        
        .adlist-stat {
            background: #fff;
            border-radius: 14px;
            padding: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
            border-left: 4px solid;
        }
        .adlist-stat.pending { border-color: #F59E0B; }
        .adlist-stat.approved { border-color: #10B981; }
        .adlist-stat.rejected { border-color: #EF4444; }
        .adlist-stat.total { border-color: #6366F1; }
        
        .adlist-stat-label { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; }
        .adlist-stat-value { font-size: 1.5rem; font-weight: 800; color: #1E1B4B; margin-top: .25rem; }
        
        .adlist-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 1px 3px rgba(0,0,0,.04), 0 6px 20px rgba(0,0,0,.05);
            overflow: hidden;
        }
        
        .adlist-filter {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #F1F5F9;
            background: #FAFBFC;
        }
        
        .adlist-filter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: .75rem;
            align-items: end;
        }
        @media (max-width: 768px) { .adlist-filter-grid { grid-template-columns: 1fr 1fr; } }
        
        .adlist-select {
            width: 100%;
            padding: .7rem 1rem;
            border: 2px solid #E2E8F0;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: .82rem;
            background: #fff;
            color: #334155;
            transition: all .2s;
        }
        .adlist-select:focus { outline: none; border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.08); }
        
        .adlist-btn {
            padding: .7rem 1.5rem;
            border: none;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: .82rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            display: flex;
            align-items: center;
            gap: .4rem;
        }
        .adlist-btn-filter { background: #6366F1; color: #fff; }
        .adlist-btn-filter:hover { background: #4F46E5; }
        .adlist-btn-clear { background: #F1F5F9; color: #64748B; text-decoration: none; }
        
        .adlist-table { width: 100%; border-collapse: collapse; }
        .adlist-table thead th {
            background: #F8FAFC;
            padding: .9rem 1.25rem;
            text-align: left;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #94A3B8;
        }
        .adlist-table tbody td {
            padding: 1rem 1.25rem;
            font-size: .84rem;
            color: #334155;
            border-bottom: 1px solid #F1F5F9;
        }
        .adlist-table tbody tr:hover td { background: #FAFBFF; }
        
        .adlist-name {
            font-weight: 700;
            color: #1E1B4B;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .adlist-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        
        .adlist-badge {
            display: inline-block;
            padding: .3rem .75rem;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .03em;
        }
        .adlist-badge-pending { background: #FEF3C7; color: #92400E; }
        .adlist-badge-approved { background: #D1FAE5; color: #065F46; }
        .adlist-badge-rejected { background: #FEE2E2; color: #991B1B; }
        
        .adlist-view-btn {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .45rem .9rem;
            background: #EEF2FF;
            color: #6366F1;
            border-radius: 8px;
            font-size: .78rem;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s;
        }
        .adlist-view-btn:hover { background: #E0E7FF; }
    </style>

    <div class="py-12 adlist-root">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-lg mb-6 flex items-center gap-3">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Stats -->
            @php
                $pendingCount = $applications->where('status','pending')->count();
                $approvedCount = $applications->where('status','approved')->count();
                $rejectedCount = $applications->where('status','rejected')->count();
                $totalCount = $applications->total();
            @endphp
            <div class="adlist-stats">
                <div class="adlist-stat total">
                    <p class="adlist-stat-label">Total</p>
                    <p class="adlist-stat-value">{{ $totalCount }}</p>
                </div>
                <div class="adlist-stat pending">
                    <p class="adlist-stat-label">Pending</p>
                    <p class="adlist-stat-value">{{ $pendingCount }}</p>
                </div>
                <div class="adlist-stat approved">
                    <p class="adlist-stat-label">Approved</p>
                    <p class="adlist-stat-value">{{ $approvedCount }}</p>
                </div>
                <div class="adlist-stat rejected">
                    <p class="adlist-stat-label">Rejected</p>
                    <p class="adlist-stat-value">{{ $rejectedCount }}</p>
                </div>
            </div>

            <!-- Filter + Table Card -->
            <div class="adlist-card">
                <div class="adlist-filter">
                    <form method="GET" class="adlist-filter-grid">
                        <select name="session" class="adlist-select">
                            <option value="">📅 All Sessions</option>
                            @foreach($sessions as $s)
                                <option value="{{ $s }}" {{ request('session') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        <select name="class_id" class="adlist-select">
                            <option value="">🏫 All Classes</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->class_name }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="adlist-select">
                            <option value="">📊 All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                        </select>
                        <div style="display: flex; gap: .5rem;">
                            <button type="submit" class="adlist-btn adlist-btn-filter">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                                Filter
                            </button>
                            <a href="{{ route('admissions.admin') }}" class="adlist-btn adlist-btn-clear">Clear</a>
                        </div>
                    </form>
                </div>

                <table class="adlist-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Session</th>
                            <th>Father</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                        <tr>
                            <td>
                                <span class="adlist-name">
                                    <span class="adlist-avatar">{{ strtoupper(substr($app->first_name, 0, 1) . substr($app->last_name, 0, 1)) }}</span>
                                    {{ $app->full_name }}
                                </span>
                            </td>
                            <td>{{ $app->class->class_name ?? 'N/A' }}</td>
                            <td><span style="font-weight: 600;">{{ $app->session }}</span></td>
                            <td>{{ $app->father_name }}</td>
                            <td>{{ $app->father_phone ?? $app->phone ?? 'N/A' }}</td>
                            <td>
                                <span class="adlist-badge 
                                    {{ $app->status == 'approved' ? 'adlist-badge-approved' : 
                                       ($app->status == 'rejected' ? 'adlist-badge-rejected' : 'adlist-badge-pending') }}">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admissions.show', $app) }}" class="adlist-view-btn">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="padding: 4rem 0; text-align: center;">
                                <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
                                <p style="color: #94A3B8; font-size: .9rem; font-weight: 500;">No applications found</p>
                                <p style="color: #CBD5E1; font-size: .8rem; margin-top: .25rem;">Try adjusting filters</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t">{{ $applications->appends(request()->query())->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>