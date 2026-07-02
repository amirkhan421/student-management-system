<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size: 1.05rem; font-weight: 700; color: #1E1B4B;">Add Fee Record</h2>
    </x-slot>

    <div style="padding: 1.5rem;">
        <div style="max-width: 650px; margin: 0 auto;">
            
            @if ($errors->any())
                <div style="background: #FEF2F2; border-left: 4px solid #EF4444; color: #991B1B; padding: .75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: .8rem;">
                    <ul style="margin: 0; padding-left: 1rem;">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <div style="background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.04); overflow: hidden;">
                
                <div style="background: linear-gradient(135deg, #1E1B4B, #3730A3); padding: 1.25rem 1.5rem; color: #fff;">
                    <div style="display: flex; align-items: center; gap: .7rem;">
                        <div style="width: 36px; height: 36px; background: rgba(255,255,255,.15); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        </div>
                        <div>
                            <p style="font-weight: 700; font-size: .9rem;">New Fee Record</p>
                            <p style="font-size: .7rem; opacity: .7;">Enter fee details for a student</p>
                        </div>
                    </div>
                </div>

                <div style="padding: 1.5rem;">
                    <form method="POST" action="{{ route('fees.store') }}">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .85rem;">
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Student *</label>
                                <select name="student_id" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                                    <option value="">-- Select --</option>
                                    @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->roll_no }})</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Class *</label>
                                <select name="class_id" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                                    <option value="">-- Select --</option>
                                    @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->class_name }}</option>@endforeach
                                </select>
                            </div>
                            <div style="grid-column: 1/-1;">
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Fee Type *</label>
                                <input type="text" name="fee_type" value="{{ old('fee_type') }}" placeholder="e.g., Tuition Fee, Exam Fee" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Amount (Rs.) *</label>
                                <input type="number" name="amount" value="{{ old('amount') }}" step="0.01" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Due Date *</label>
                                <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d')) }}" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            </div>
                        </div>
                        <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
                            <button type="submit" style="display: inline-flex; align-items: center; gap: .3rem; background: #6366F1; color: #fff; padding: .55rem 1.2rem; border: none; border-radius: 8px; font-size: .82rem; font-weight: 600; cursor: pointer;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                Save Fee Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>