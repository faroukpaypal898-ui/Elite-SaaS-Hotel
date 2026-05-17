@extends('layouts.admin')

@section('title', 'Ticket #' . $ticket->ticket_number)
@section('page_title', 'Support Request')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <a href="{{ route('admin.support.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white flex items-center gap-2 group transition mb-3">
            <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            Back to Support History
        </a>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-black text-slate-800 dark:text-white">{{ $ticket->subject }}</h1>
            <span class="text-xs font-mono font-bold text-slate-400 uppercase tracking-widest">{{ $ticket->ticket_number }}</span>
        </div>
    </div>
    
    <div class="flex items-center gap-2">
        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Status:</span>
        @php $sColors = ['open' => 'emerald', 'pending' => 'amber', 'closed' => 'slate']; $sColor = $sColors[$ticket->status] ?? 'slate'; @endphp
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $sColor }}-50 dark:bg-{{ $sColor }}-900/20 text-{{ $sColor }}-600 dark:text-{{ $sColor }}-400 uppercase">
            {{ $ticket->status }}
        </span>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
    
    <div class="xl:col-span-3 space-y-6">
        
        {{-- Message Thread --}}
        <div class="space-y-6">
            @foreach($ticket->messages as $message)
                @php $isAdmin = $message->user->hasRole('Super Admin'); @endphp
                <div class="flex @if($isAdmin) justify-start @else justify-end @endif">
                    <div class="max-w-[85%] @if($isAdmin) bg-white dark:bg-slate-800 @else bg-indigo-600 text-white @endif rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700 relative">
                        <div class="flex items-center justify-between gap-8 mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-widest @if($isAdmin) text-indigo-500 @else text-white/70 @endif">
                                {{ $isAdmin ? 'Elite Platform Support' : 'You (Hotel Admin)' }}
                            </span>
                            <span class="text-[9px] font-semibold @if($isAdmin) text-slate-400 @else text-white/50 @endif uppercase">
                                {{ $message->created_at->format('M d, H:i') }}
                            </span>
                        </div>
                        <p class="text-sm leading-relaxed @if(!$isAdmin) font-medium @endif">
                            {!! nl2br(e($message->message)) !!}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Reply Form --}}
        @if($ticket->status !== 'closed')
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-reply text-indigo-500"></i>
                Send a Reply
            </h3>
            <form action="{{ route('admin.support.reply', $ticket) }}" method="POST">
                @csrf
                <textarea name="message" rows="4" required placeholder="Type your message here..." class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all outline-none resize-none mb-4"></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none items-center gap-2 flex">
                        Send Message
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                    </button>
                </div>
            </form>
        </div>
        @else
        <div class="bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700 p-8 text-center">
            <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-400">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h3 class="font-bold text-slate-700 dark:text-slate-300">This ticket is closed</h3>
            <p class="text-sm text-slate-400 mt-1">If you need further assistance, please open a new ticket or reply to reopen this one (if enabled).</p>
        </div>
        @endif

    </div>

    {{-- Sidebar Info --}}
    <div class="space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-6 shadow-sm">
            <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-4 pb-4 border-b border-slate-50 dark:border-slate-700">Ticket Details</h3>
            
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Created</p>
                    <p class="text-sm font-bold text-slate-700 dark:text-white">{{ $ticket->created_at->format('M d, Y @ H:i') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Category</p>
                    <p class="text-sm font-bold text-slate-700 dark:text-white capitalize">{{ $ticket->category }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Priority</p>
                    @php $pColors = ['low' => 'slate', 'medium' => 'amber', 'high' => 'rose']; $pColor = $pColors[$ticket->priority] ?? 'slate'; @endphp
                    <span class="text-sm font-bold text-{{ $pColor }}-600 dark:text-{{ $pColor }}-400 capitalize">{{ $ticket->priority }}</span>
                </div>
            </div>
        </div>

        <div class="bg-indigo-50 dark:bg-indigo-900/10 rounded-2xl border border-indigo-100 dark:border-indigo-700/30 p-6">
            <div class="flex items-center gap-3 mb-3 text-indigo-600 dark:text-indigo-400">
                <i class="fa-solid fa-circle-info"></i>
                <h3 class="text-sm font-bold">Support Guarantee</h3>
            </div>
            <p class="text-xs text-indigo-600/80 dark:text-indigo-400/80 leading-relaxed">
                Elite Tier subscribers receive priority support. All tickets are reviewed by our platform engineers.
            </p>
        </div>
    </div>

</div>
@endsection
