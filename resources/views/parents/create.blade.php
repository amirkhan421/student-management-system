<x-app-layout>
 

    <div style="padding: 0rem;">
        <div style="max-width: 700px; margin: 0 auto;">
            
            @if ($errors->any())
                <div style="background: #FEF2F2; border-left: 4px solid #EF4444; color: #991B1B; padding: .75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: .8rem;">
                    <ul style="margin: 0; padding-left: 1rem;">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <div style="background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.04); overflow: hidden;">
                
                <div style="background: linear-gradient(135deg, #1E1B4B, #3730A3); padding: 1.25rem 1.5rem; color: #fff;">
                    <div style="display: flex; align-items: center; gap: .7rem;">
                        <div style="width: 36px; height: 36px; background: rgba(255,255,255,.15); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                        <div>
                            <p style="font-weight: 700; font-size: .9rem;">New Parent Account</p>
                            <p style="font-size: .7rem; opacity: .7;">Create login for a parent & link to child</p>
                        </div>
                    </div>
                </div>

                <div style="padding: 1.5rem;">
                    <form method="POST" action="{{ route('parents.store') }}">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .85rem;">
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Parent Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;">
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Student (Child) *</label>
                                <select name="student_id" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                                    <option value="">-- Select Student --</option>
                                    @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->roll_no }})</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Password *</label>
                                <input type="password" name="password" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            </div>
                            <div>
                                <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Confirm Password *</label>
                                <input type="password" name="password_confirmation" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            </div>
                        </div>
                        <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
                            <button type="submit" style="display: inline-flex; align-items: center; gap: .3rem; background: #6366F1; color: #fff; padding: .55rem 1.2rem; border: none; border-radius: 8px; font-size: .82rem; font-weight: 600; cursor: pointer;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                Create Parent Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>