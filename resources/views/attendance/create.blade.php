<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        .ma-root { font-family: 'Inter', sans-serif; padding: 0%; }
        
        .ma-card {
            background: #fff; border-radius: 16px; width: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }
        .ma-card-header {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            padding: 1.5rem 2rem; color: #fff;
            display: flex; align-items: center; gap: 1rem;
        }
        .ma-header-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: rgba(255,255,255,.15); border: 1.5px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .ma-header-icon svg { width: 22px; height: 22px; }
        .ma-header-title { font-size: 1.1rem; font-weight: 800; }
        .ma-header-sub { font-size: .78rem; opacity: .8; margin-top: 2px; }
        
        .ma-card-body { padding: 2rem; }
        
        .ma-field { margin-bottom: 1rem; }
        .ma-label {
            display: block; font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
            color: #64748B; margin-bottom: .35rem;
        }
        .ma-req { color: #EF4444; }
        
        .ma-select, .ma-date {
            width: 100%; padding: .65rem .85rem;
            border: 1.5px solid #E2E8F0; border-radius: 10px;
            font-size: .85rem; font-family: 'Inter', sans-serif;
            background: #F8FAFC; color: #1E293B; font-weight: 500;
            transition: all .18s; appearance: none;
        }
        .ma-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%2394A3B8' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right .85rem center;
            background-color: #F8FAFC; padding-right: 2.5rem;
        }
        .ma-select:focus, .ma-date:focus {
            outline: none; border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.08); background: #fff;
        }
        
        .ma-divider {
            height: 1px; background: #F1F5F9; margin: 1.25rem 0;
        }
        
        .ma-table-wrap { overflow-x: auto; }
        .ma-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        .ma-table thead th {
            background: #F8FAFC; padding: .75rem 1rem; text-align: left;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .07em; color: #94A3B8;
        }
        .ma-table tbody td {
            padding: .75rem 1rem; border-bottom: 1px solid #F1F5F9; color: #334155;
        }
        .ma-table tbody tr:hover td { background: #FAFBFF; }
        
        .ma-status-select {
            padding: .45rem .7rem; border: 1.5px solid #E2E8F0;
            border-radius: 8px; font-size: .8rem; font-family: 'Inter', sans-serif;
            background: #F8FAFC; color: #334155;
        }
        
        .ma-btn-submit {
            display: inline-flex; align-items: center; gap: .4rem;
            margin-top: 1.25rem;
            padding: .65rem 1.3rem; border-radius: 10px;
            font-size: .85rem; font-weight: 600; font-family: 'Inter', sans-serif;
            background: #6366F1; color: #fff; border: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.25);
            cursor: pointer; transition: all .18s;
        }
        .ma-btn-submit:hover { background: #4F46E5; transform: translateY(-1px); }
        .ma-btn-submit svg { width: 15px; height: 15px; }
    </style>

    <div class="ma-root">
        <div class="ma-card">
            
            <div class="ma-card-header">
                <div class="ma-header-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div>
                    <div class="ma-header-title">Mark Attendance</div>
                    <div class="ma-header-sub">Select class and mark student attendance</div>
                </div>
            </div>

            <div class="ma-card-body">
                <div class="ma-field">
                    <label class="ma-label">Select Class <span class="ma-req">*</span></label>
                    <select id="class_select" class="ma-select" onchange="loadStudents(this.value)">
                        <option value="">— Select Class —</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>

                <form id="attendance_form" method="POST" action="{{ route('attendance.store') }}" style="display:none;">
                    @csrf
                    <input type="hidden" name="class_id" id="form_class_id">
                    
                    <div class="ma-divider"></div>
                    
                    <div class="ma-field">
                        <label class="ma-label">Date <span class="ma-req">*</span></label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="ma-date" required>
                    </div>

                    <div class="ma-divider"></div>
                    
                    <div id="student_list">Loading students...</div>

                    <button type="submit" class="ma-btn-submit">
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Save Attendance
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function loadStudents(classId) {
        if (!classId) {
            document.getElementById('attendance_form').style.display = 'none';
            return;
        }
        document.getElementById('form_class_id').value = classId;
        fetch('/attendance/get-students?class_id=' + classId)
            .then(r => r.json())
            .then(data => {
                var html = '<div class="ma-table-wrap"><table class="ma-table"><thead><tr>';
                html += '<th>Student</th><th>Roll No</th><th>Status</th>';
                html += '</tr></thead><tbody>';
                data.forEach(function(s) {
                    html += '<tr>';
                    html += '<td style="font-weight:600;">' + s.first_name + ' ' + s.last_name + '</td>';
                    html += '<td>' + s.roll_no + '</td>';
                    html += '<td><select name="attendance[' + s.id + ']" class="ma-status-select">';
                    html += '<option value="present">✅ Present</option>';
                    html += '<option value="absent">❌ Absent</option>';
                    html += '<option value="late">⏰ Late</option>';
                    html += '</select></td></tr>';
                });
                html += '</tbody></table></div>';
                document.getElementById('student_list').innerHTML = html;
                document.getElementById('attendance_form').style.display = 'block';
            })
            .catch(err => {
                document.getElementById('student_list').innerHTML = '<p style="color:#EF4444;">Error loading students.</p>';
            });
    }
    </script>
</x-app-layout>