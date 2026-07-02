<x-app-layout>
    <x-slot name="header"><h2 style="font-size: 1.05rem; font-weight: 700; color: #1E1B4B;">Add Results</h2></x-slot>
    <div style="padding: 1.5rem;">
        <div style="max-width: 700px; margin: 0 auto;">
            <div style="background: #221b1b; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.04); padding: 1.5rem;">
                <form method="POST" action="{{ route('results.store') }}">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: .75rem; margin-bottom: 1.25rem;">
                        <div>
                            <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Class *</label>
                            <select name="class_id" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                                <option value="">-- Select --</option>
                                @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->class_name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Subject *</label>
                            <select name="subject_id" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                                <option value="">-- Select --</option>
                                @foreach($subjects as $subject)<option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Exam *</label>
                            <select name="exam_type" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                                <option value="midterm">Midterm</option>
                                <option value="final">Final</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Student *</label>
                        <select name="student_id" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                            <option value="">-- Select Student --</option>
                            @foreach(\App\Models\Student::where('status', 'active')->get() as $student)
                                <option value="{{ $student->id }}">{{ $student->full_name }} ({{ $student->roll_no }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 1.25rem;">
                        <label style="display: block; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8; margin-bottom: .3rem;">Marks (0-100) *</label>
                        <input type="number" name="marks_obtained" min="0" max="100" style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .82rem; background: #F8FAFC;" required>
                    </div>
                    <button type="submit" style="display: inline-flex; align-items: center; gap: .35rem; background: #6366F1; color: #fff; padding: .55rem 1.1rem; border-radius: 8px; font-size: .82rem; font-weight: 600; border: none; cursor: pointer;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        Save Result
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>