<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem;">
            <h2 style="font-size: 1.05rem; font-weight: 700; color: #1E1B4B;">Fee Management</h2>
            <a href="{{ route('fees.create') }}" style="display: inline-flex; align-items: center; gap: .3rem; background: #6366F1; color: #fff; padding: .4rem .8rem; border-radius: 8px; font-size: .75rem; font-weight: 600; text-decoration: none;">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Fee Record
            </a>
        </div>
    </x-slot>

    <div style="padding: 1.5rem;">
        <div style="max-width: 100%; margin: 0 auto;">
            
            @if(session('success'))
                <div style="background: #ECFDF5; border-left: 4px solid #10B981; color: #065F46; padding: .75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: .85rem;">{{ session('success') }}</div>
            @endif

            <div style="background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.04); padding: 1rem; margin-bottom: 1rem;">
                <form method="GET" action="{{ route('fees.index') }}">
                    <div style="display: flex; gap: .5rem; flex-wrap: wrap;">
                        <select name="class_id" style="padding: .5rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .8rem; background: #F8FAFC; min-width: 150px;">
                            <option value="">All Classes</option>
                            @foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->class_name }}</option>@endforeach
                        </select>
                        <select name="status" style="padding: .5rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .8rem; background: #F8FAFC; min-width: 130px;">
                            <option value="">All Status</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                        </select>
                        <button type="submit" style="background: #6366F1; color: #fff; padding: .5rem 1rem; border: none; border-radius: 8px; font-size: .8rem; font-weight: 600; cursor: pointer;">Filter</button>
                    </div>
                </form>
            </div>

            <div style="background: #fff; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.04); overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: .82rem;">
                        <thead>
                            <tr style="background: #F8FAFC;">
                                <th style="padding: .7rem 1rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Student</th>
                                <th style="padding: .7rem 1rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Fee Type</th>
                                <th style="padding: .7rem 1rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Amount</th>
                                <th style="padding: .7rem 1rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Paid</th>
                                <th style="padding: .7rem 1rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Due</th>
                                <th style="padding: .7rem 1rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Status</th>
                                <th style="padding: .7rem 1rem; text-align: left; font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94A3B8;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fees as $fee)
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td style="padding: .7rem 1rem; font-weight: 600; color: #1E1B4B;">{{ $fee->student->full_name ?? 'N/A' }}</td>
                                <td style="padding: .7rem 1rem; color: #64748B;">{{ $fee->fee_type }}</td>
                                <td style="padding: .7rem 1rem;">Rs. {{ number_format($fee->amount) }}</td>
                                <td style="padding: .7rem 1rem;">Rs. {{ number_format($fee->paid_amount) }}</td>
                                <td style="padding: .7rem 1rem;">Rs. {{ number_format($fee->amount - $fee->paid_amount) }}</td>
                                <td style="padding: .7rem 1rem;">
                                    <span style="font-size: .68rem; font-weight: 700; padding: 3px 8px; border-radius: 10px;
                                        {{ $fee->status == 'paid' ? 'background: #D1FAE5; color: #065F46;' : ($fee->status == 'partial' ? 'background: #FEF3C7; color: #92400E;' : 'background: #FEE2E2; color: #991B1B;') }}">
                                        {{ ucfirst($fee->status) }}
                                    </span>
                                </td>
                                <td style="padding: .7rem 1rem;">
                                    <div style="display: flex; gap: .5rem; align-items: center;">
                                        @if($fee->status != 'paid')
                                        <button onclick="var m=document.getElementById('payModal{{ $fee->id }}'); m.classList.remove('hidden'); m.style.display='flex';" style="color: #10B981; font-weight: 600; font-size: .78rem; background: none; border: none; cursor: pointer;">Pay</button>
                                        @endif
                                        <form action="{{ route('fees.destroy', $fee) }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" style="color: #EF4444; font-weight: 600; font-size: .78rem; background: none; border: none; cursor: pointer;" onclick="return confirm('Delete?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" style="padding: 2rem; text-align: center; color: #94A3B8;">No fee records</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div style="padding: .75rem 1rem; border-top: 1px solid #F1F5F9;">{{ $fees->links() }}</div>
            </div>
        </div>
    </div>

    @foreach($fees as $fee)
    @if($fee->status != 'paid')
    <div id="payModal{{ $fee->id }}" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,.5); align-items: center; justify-content: center; z-index: 200;">
        <div style="background: #fff; padding: 1.5rem; border-radius: 14px; width: 380px; box-shadow: 0 8px 30px rgba(0,0,0,.2);">
            <h3 style="font-size: 1rem; font-weight: 700; color: #1E1B4B; margin-bottom: 1rem;">Pay Fee - {{ $fee->student->full_name ?? '' }}</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; margin-bottom: 1rem; font-size: .85rem;">
                <div><strong>Total:</strong> Rs. {{ number_format($fee->amount) }}</div>
                <div><strong>Paid:</strong> Rs. {{ number_format($fee->paid_amount) }}</div>
                <div style="grid-column: 1/-1; color: #EF4444; font-weight: 600;"><strong>Due:</strong> Rs. {{ number_format($fee->amount - $fee->paid_amount) }}</div>
            </div>
            <form method="POST" action="{{ route('fees.pay', $fee) }}">
                @csrf
                <input type="number" name="paid_amount" step="0.01" max="{{ $fee->amount - $fee->paid_amount }}" 
                       style="width: 100%; padding: .6rem .8rem; border: 1.5px solid #E2E8F0; border-radius: 8px; font-size: .85rem; margin-bottom: 1rem;" placeholder="Enter amount" required>
                <div style="display: flex; gap: .5rem; justify-content: flex-end;">
                    <button type="button" onclick="var m=document.getElementById('payModal{{ $fee->id }}'); m.classList.add('hidden'); m.style.display='none';" style="padding: .5rem 1rem; background: #E2E8F0; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: .8rem;">Cancel</button>
                    <button type="submit" style="padding: .5rem 1rem; background: #10B981; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: .8rem;">Pay</button>
                </div>
            </form>
        </div>
    </div>
    @endif
    @endforeach
</x-app-layout>