<x-app-layout>
  <x-slot name="header">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem;">
        <div>
            <h2 style="font-size: 1.05rem; font-weight: 700; color: #1E1B4B; margin: 0;">Parents</h2>
            <p style="font-size: .72rem; color: #94A3B8; margin: 2px 0 0 0;">Manage parent accounts linked to students</p>
        </div>
        <a href="{{ route('parents.create') }}" style="display: inline-flex; align-items: center; gap: .35rem; background: #6366F1; color: #fff; padding: .5rem .9rem; border-radius: 8px; font-size: .78rem; font-weight: 600; text-decoration: none; white-space: nowrap;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Parent
        </a>
    </div>
</x-slot>

    <div style="padding: 1.5rem;">
        @if(session('success'))
            <div style="background: #ECFDF5; border-left: 4px solid #10B981; color: #065F46; padding: .75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: .85rem; display: flex; align-items: center; gap: .5rem;">
                <svg width="16" height="16" fill="none" stroke="#10B981" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <div style="background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.04); overflow: hidden;">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #F8FAFC; border-bottom: 2px solid #E2E8F0;">
                            <th style="padding: .85rem 1.25rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Parent</th>
                            <th style="padding: .85rem 1.25rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Email</th>
                            <th style="padding: .85rem 1.25rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Phone</th>
                            <th style="padding: .85rem 1.25rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Child</th>
                            <th style="padding: .85rem 1.25rem; text-align: center; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parents as $parent)
                        <tr style="border-bottom: 1px solid #F1F5F9; transition: background .15s;" onmouseover="this.style.background='#FAFBFF'" onmouseout="this.style.background=''">
                            <td style="padding: .9rem 1.25rem;">
                                <div style="display: flex; align-items: center; gap: .6rem;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #6366F1, #8B5CF6); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .75rem; flex-shrink: 0;">
                                        {{ strtoupper(substr($parent->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #1E1B4B; font-size: .85rem;">{{ $parent->name }}</div>
                                        <div style="font-size: .7rem; color: #94A3B8;">Parent</div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: .9rem 1.25rem; color: #64748B; font-size: .85rem;">{{ $parent->email }}</td>
                            <td style="padding: .9rem 1.25rem; color: #64748B; font-size: .85rem;">{{ $parent->phone ?? '—' }}</td>
                            <td style="padding: .9rem 1.25rem;">
                                <span style="display: inline-flex; align-items: center; gap: .35rem; background: #EEF2FF; color: #6366F1; padding: .25rem .65rem; border-radius: 6px; font-size: .78rem; font-weight: 600;">
                                    {{ $parent->student->full_name ?? 'N/A' }}
                                </span>
                            </td>
                            <td style="padding: .9rem 1.25rem; text-align: center;">
                                <form action="{{ route('parents.destroy', $parent) }}" method="POST" style="display: inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="color: #EF4444; background: #FEF2F2; border: none; padding: .35rem .7rem; border-radius: 6px; font-size: .75rem; font-weight: 600; cursor: pointer; transition: all .15s;" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'" onclick="return confirm('Delete this parent?')">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 3px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 3rem; text-align: center;">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: #F1F5F9; display: flex; align-items: center; justify-content: center; margin: 0 auto .75rem;">
                                    <svg width="22" height="22" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                </div>
                                <p style="color: #94A3B8; font-size: .85rem; font-weight: 500;">No parents found</p>
                                <p style="color: #CBD5E1; font-size: .75rem; margin-top: .25rem;">Click "Add Parent" to create one</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($parents->hasPages())
            <div style="padding: .75rem 1.25rem; border-top: 1px solid #F1F5F9;">{{ $parents->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>