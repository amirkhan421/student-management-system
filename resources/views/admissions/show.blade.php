<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .ad-root { font-family: 'Inter', sans-serif; padding: 0% }
        
        .ad-card {
            width: 100%;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
            overflow: hidden;
        }
        
        .ad-card-header {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            padding: 1rem 1.5rem;
            color: #fff;
        }
        .ad-card-header h3 { font-size: 1rem; font-weight: 700; }
        .ad-card-header p { font-size: .75rem; opacity: .85; margin-top: .15rem; }
        
        .ad-body { padding: 1.5rem; }
        
        .ad-section-title {
            font-size: .78rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
            color: #6366F1; margin-bottom: 1rem;
            display: flex; align-items: center; gap: .4rem;
        }
        
        .ad-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        @media (max-width: 768px) { .ad-grid { grid-template-columns: 1fr; } }
        
        .ad-info-block {
            background: #F8FAFC; border-radius: 12px; padding: 1rem;
        }
        
        .ad-info-row {
            display: flex; justify-content: space-between;
            padding: .5rem 0; border-bottom: 1px solid #E2E8F0;
            font-size: .82rem;
        }
        .ad-info-row:last-child { border-bottom: none; }
        .ad-info-label { color: #64748B; font-weight: 500; }
        .ad-info-value { color: #1E1B4B; font-weight: 600; text-align: right; }
        
        .ad-status-badge {
            display: inline-block; padding: .3rem .75rem;
            border-radius: 20px; font-size: .7rem; font-weight: 700; letter-spacing: .03em;
        }
        .ad-status-pending { background: #FEF3C7; color: #92400E; }
        .ad-status-approved { background: #D1FAE5; color: #065F46; }
        .ad-status-rejected { background: #FEE2E2; color: #991B1B; }
        
        .ad-actions {
            margin-top: 1.5rem; padding-top: 1.5rem;
            border-top: 2px solid #F1F5F9;
            display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
        }
        @media (max-width: 768px) { .ad-actions { grid-template-columns: 1fr; } }
        
        .ad-action-card {
            border-radius: 14px; padding: 1.25rem; border: 2px solid;
        }
        .ad-action-approve { background: linear-gradient(135deg, #ECFDF5, #D1FAE5); border-color: #6EE7B7; }
        .ad-action-reject { background: linear-gradient(135deg, #FEF2F2, #FEE2E2); border-color: #FCA5A5; }
        
        .ad-action-title { font-size: .9rem; font-weight: 700; margin-bottom: .75rem; }
        .ad-action-approve .ad-action-title { color: #065F46; }
        .ad-action-reject .ad-action-title { color: #991B1B; }
        
        .ad-input {
            width: 100%; padding: .65rem .85rem;
            border: 1.5px solid #E2E8F0; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: .82rem;
            transition: all .2s; background: #fff;
        }
        .ad-input:focus { outline: none; border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.08); }
        
        .ad-btn {
            width: 100%; padding: .7rem 1.25rem; border: none; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: .85rem; font-weight: 700;
            cursor: pointer; transition: all .2s;
            display: flex; align-items: center; justify-content: center; gap: .4rem;
        }
        .ad-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.12); }
        .ad-btn-approve { background: #10B981; color: #fff; }
        .ad-btn-reject { background: #EF4444; color: #fff; }
        
        .ad-result {
            margin-top: 1.25rem; background: #F1F5F9; border-radius: 12px;
            padding: 1rem; border-left: 4px solid #6366F1;
        }
        .ad-result-row { font-size: .82rem; padding: .3rem 0; color: #334155; }
        .ad-result-row strong { color: #1E1B4B; }
        
        .ad-back {
            display: inline-flex; align-items: center; gap: .35rem;
            color: #64748B; font-size: .82rem; font-weight: 600;
            text-decoration: none; margin-top: .75rem;
        }
        .ad-back:hover { color: #1E1B4B; }
    </style>

    <div class="ad-root">
        @if($errors->any())
            <div style="background: #FEF2F2; border-left: 4px solid #EF4444; color: #991B1B; padding: .75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: .82rem;">
                @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="ad-card">
            <div class="ad-card-header">
                <h3>📋 Application #{{ $admission->id }}</h3>
                <p>Submitted on {{ $admission->created_at->format('d M Y, h:i A') }}</p>
            </div>

            <div class="ad-body">
                <div style="margin-bottom: 1.5rem;">
                    <span class="ad-status-badge {{ $admission->status == 'approved' ? 'ad-status-approved' : ($admission->status == 'rejected' ? 'ad-status-rejected' : 'ad-status-pending') }}">
                        {{ strtoupper($admission->status) }}
                    </span>
                    <span style="margin-left: .6rem; font-size: .82rem; color: #64748B;">
                        Session: <strong>{{ $admission->session }}</strong> | Class: <strong>{{ $admission->class->class_name ?? 'N/A' }}</strong>
                    </span>
                </div>

                <div class="ad-grid">
                    <div>
                        <h4 class="ad-section-title">👦 Child Information</h4>
                        <div class="ad-info-block">
                            <div class="ad-info-row"><span class="ad-info-label">Full Name</span><span class="ad-info-value">{{ $admission->full_name }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Date of Birth</span><span class="ad-info-value">{{ $admission->dob->format('d M Y') }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Gender</span><span class="ad-info-value">{{ ucfirst($admission->gender) }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Email</span><span class="ad-info-value">{{ $admission->email ?? 'N/A' }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Phone</span><span class="ad-info-value">{{ $admission->phone ?? 'N/A' }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Previous School</span><span class="ad-info-value">{{ $admission->previous_school ?? 'N/A' }}</span></div>
                        </div>
                    </div>
                    <div>
                        <h4 class="ad-section-title">👨‍👩‍👧 Parent Information</h4>
                        <div class="ad-info-block">
                            <div class="ad-info-row"><span class="ad-info-label">Father Name</span><span class="ad-info-value">{{ $admission->father_name }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Father Phone</span><span class="ad-info-value">{{ $admission->father_phone ?? 'N/A' }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Mother Name</span><span class="ad-info-value">{{ $admission->mother_name ?? 'N/A' }}</span></div>
                            <div class="ad-info-row"><span class="ad-info-label">Address</span><span class="ad-info-value">{{ $admission->address ?? 'N/A' }}</span></div>
                        </div>
                    </div>
                </div>

                @if($admission->status == 'pending')
                <div class="ad-actions">
                    <div class="ad-action-card ad-action-approve">
                        <h4 class="ad-action-title">✅ Approve Application</h4>
                        <form method="POST" action="{{ route('admissions.approve', $admission) }}">
                            @csrf
                            <div style="margin-bottom: .75rem;">
                                <label style="display: block; font-size: .78rem; font-weight: 600; color: #334155; margin-bottom: .35rem;">Assign Roll Number *</label>
                                <input type="text" name="roll_no" class="ad-input" placeholder="e.g., 2026-001" required>
                            </div>
                            <button type="submit" class="ad-btn ad-btn-approve">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                Approve & Create Student
                            </button>
                        </form>
                    </div>
                    <div class="ad-action-card ad-action-reject">
                        <h4 class="ad-action-title">❌ Reject Application</h4>
                        <form method="POST" action="{{ route('admissions.reject', $admission) }}">
                            @csrf
                            <div style="margin-bottom: .75rem;">
                                <label style="display: block; font-size: .78rem; font-weight: 600; color: #334155; margin-bottom: .35rem;">Reason for Rejection</label>
                                <textarea name="remarks" rows="3" class="ad-input" placeholder="Enter reason..."></textarea>
                            </div>
                            <button type="submit" class="ad-btn ad-btn-reject">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                Reject Application
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                @if($admission->status != 'pending')
                <div class="ad-result">
                    <div class="ad-result-row"><strong>Status:</strong> <span class="ad-status-badge {{ $admission->status == 'approved' ? 'ad-status-approved' : 'ad-status-rejected' }}">{{ strtoupper($admission->status) }}</span></div>
                    <div class="ad-result-row"><strong>Remarks:</strong> {{ $admission->remarks ?? 'N/A' }}</div>
                    <div class="ad-result-row"><strong>Processed by:</strong> {{ $admission->approvedBy->name ?? 'N/A' }}</div>
                    <div class="ad-result-row"><strong>Processed at:</strong> {{ $admission->approved_at ? $admission->approved_at->format('d M Y, h:i A') : 'N/A' }}</div>
                </div>
                @endif
            </div>
        </div>

        <a href="{{ route('admissions.admin') }}" class="ad-back">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Applications
        </a>
    </div>
</x-app-layout>