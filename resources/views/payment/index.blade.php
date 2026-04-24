@extends('layout')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-amber-400 text-sm font-medium tracking-widest uppercase mb-1">Finance</p>
            <h2 style="font-family:'Playfair Display',serif;" class="text-4xl font-bold text-white">Payments</h2>
        </div>
        @can('admin')
        <a href="/payments/create"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0a0f1e] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-500/25"
           style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Payment
        </a>
        @endcan
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-[#111827] border border-white/5 rounded-2xl p-5">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Total Paid</p>
            <p class="text-2xl font-bold text-white">${{ number_format($payments->where('status','paid')->sum('amount'), 2) }}</p>
            <p class="text-xs text-emerald-400 mt-1">{{ $payments->where('status','paid')->count() }} payments validated</p>
        </div>
        <div class="bg-[#111827] border border-white/5 rounded-2xl p-5">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Pending</p>
            <p class="text-2xl font-bold text-white">${{ number_format($payments->where('status','pending')->sum('amount'), 2) }}</p>
            <p class="text-xs text-amber-400 mt-1">{{ $payments->where('status','pending')->count() }} awaiting validation</p>
        </div>
        <div class="bg-[#111827] border border-white/5 rounded-2xl p-5">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Total Volume</p>
            <p class="text-2xl font-bold text-white">${{ number_format($payments->sum('amount'), 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $payments->count() }} transactions</p>
        </div>
    </div>

    {{-- Status Filter --}}
    <div class="flex items-center gap-2">
        @foreach(['All', 'pending', 'paid', 'cancelled'] as $s)
        <a href="{{ $s === 'All' ? '/payments' : '/payments?status='.$s }}"
           class="px-3.5 py-1.5 rounded-lg text-xs font-medium transition-colors border
           {{ (request('status', 'All') === ($s === 'All' ? 'All' : $s))
               ? 'bg-amber-400/15 text-amber-400 border-amber-400/30'
               : 'text-gray-500 hover:text-gray-300 border-white/5 hover:border-white/10' }}">
            {{ ucfirst($s) }}
        </a>
        @endforeach
    </div>

    {{-- Table Card --}}
    <div class="bg-[#111827] border border-white/5 rounded-2xl overflow-hidden">

        <div class="grid grid-cols-12 px-6 py-3 border-b border-white/5 bg-white/[0.02]">
            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Freelancer</div>
            <div class="col-span-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Project</div>
            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</div>
            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</div>
            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">Actions</div>
        </div>

        @forelse($payments as $payment)
        @php
            $statusStyles = [
                'paid'      => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                'pending'   => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
            ];
            $style = $statusStyles[strtolower($payment->status)] ?? 'bg-gray-500/10 text-gray-400 border-gray-500/20';
        @endphp
        <div class="grid grid-cols-12 px-6 py-4 border-b border-white/[0.04] hover:bg-white/[0.02] transition-colors items-center group">

            {{-- Freelancer --}}
            <div class="col-span-3 flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-amber-500 to-orange-700 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                    {{ strtoupper(substr($payment->freelancer->name ?? 'F', 0, 1)) }}
                </div>
                <span class="text-sm text-gray-300">{{ $payment->freelancer->name ?? '—' }}</span>
            </div>

            {{-- Project --}}
            <div class="col-span-3">
                <p class="text-sm text-gray-400 truncate">{{ $payment->project->name ?? '—' }}</p>
            </div>

            {{-- Amount --}}
            <div class="col-span-2">
                <p class="text-sm font-semibold text-white">${{ number_format($payment->amount, 2) }}</p>
                @if($payment->paid_at)
                <p class="text-xs text-gray-600">{{ \Carbon\Carbon::parse($payment->paid_at)->format('M j, Y') }}</p>
                @endif
            </div>

            {{-- Status --}}
            <div class="col-span-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $style }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    {{ ucfirst($payment->status) }}
                </span>
            </div>

            {{-- Actions --}}
            <div class="col-span-2 flex items-center justify-end gap-2">
                @if(strtolower($payment->status) === 'pending')
                @can('admin')
                <form action="/payments/{{ $payment->id }}/validate" method="POST"
                      onsubmit="return confirm('Validate this payment of ${{ number_format($payment->amount, 2) }}?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-emerald-400 border border-emerald-500/20 bg-emerald-500/10 hover:bg-emerald-500/20 transition-colors opacity-0 group-hover:opacity-100">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        Validate
                    </button>
                </form>
                @endcan
                @endif
                <form action="/payments/{{ $payment->id }}" method="POST"
                      onsubmit="return confirm('Delete this payment record?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-8 h-8 rounded-lg bg-white/5 hover:bg-red-500/10 flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                        <svg class="w-3.5 h-3.5 text-gray-500 hover:text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                    </button>
                </form>
            </div>

        </div>
        @empty
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-14 h-14 bg-white/5 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium">No payments found</p>
            <p class="text-gray-600 text-sm mt-1">Payments will appear once projects are completed</p>
        </div>
        @endforelse

    </div>

    @if($payments instanceof \Illuminate\Pagination\LengthAwarePaginator && $payments->hasPages())
    <div>{{ $payments->links() }}</div>
    @endif

</div>

@endsection
