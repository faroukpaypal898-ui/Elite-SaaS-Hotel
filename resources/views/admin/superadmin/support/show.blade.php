@extends('layouts.superadmin')

@section('title', 'Manage Ticket #' . $ticket->ticket_number)
@section('page_title', 'Support Management')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <a href="{{ route('superadmin.support.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white flex items-center gap-2 group transition mb-3">
            <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
            Back to All Requests
        </a>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-black text-slate-800 dark:text-white">{{ $ticket->subject }}</h1>
            <span class="px-2 py-0.5 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black uppercase rounded">{{ $ticket->ticket_number }}</span>
        </div>
        <p class="text-sm text-slate-400 mt-0.5">Ticket from <span class="font-bold text-slate-600 dark:text-slate-300">{{ $ticket->hotel->name ?? 'Platform' }}</span> • Created {{ $ticket->created_at->diffForHumans() }}</p>
    </div>
    
    <div class="flex items-center gap-3">
        @if($ticket->status !== 'closed')
            <form action="{{ route('superadmin.support.close', $ticket) }}" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 font-bold rounded-xl transition text-xs uppercase tracking-widest">
                    <i class="fa-solid fa-lock mr-1"></i> Close Ticket
                </button>
            </form>
        @endif
        @php $sColors = ['open' => 'emerald', 'pending' => 'amber', 'closed' => 'slate']; $sColor = $sColors[$ticket->status] ?? 'slate'; @endphp
        <span class="px-4 py-2 rounded-xl text-xs font-black bg-{{ $sColor }}-50 dark:bg-{{ $sColor }}-900/20 text-{{ $sColor }}-600 dark:text-{{ $sColor }}-400 uppercase tracking-widest border border-{{ $sColor }}-200 dark:border-{{ $sColor }}-700/30">
            {{ $ticket->status }}
        </span>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
    
    {{-- Chat Thread --}}
    <div class="xl:col-span-3 space-y-6">
        <div class="space-y-6">
            @foreach($ticket->messages as $message)
                @php $isMe = $message->user_id === auth()->id(); @endphp
                <div class="flex @if($isMe) justify-end @else justify-start @endif">
                    <div class="max-w-[85%] @if($isMe) bg-indigo-600 text-white @else bg-white dark:bg-slate-800 @endif rounded-2xl p-5 shadow-sm border border-slate-100 dark:border-slate-700">
                        <div class="flex items-center justify-between gap-8 mb-2">
                            <span class="text-[10px] font-black uppercase tracking-widest @if($isMe) text-white/70 @else text-indigo-500 @endif">
                                {{ $isMe ? 'My Reply' : ($message->user->name . ' (Hotel)') }}
                            </span>
                            <span class="text-[9px] font-semibold @if($isMe) text-white/50 @else text-slate-400 @endif uppercase">
                                {{ $message->created_at->format('M d, H:i') }}
                            </span>
                        </div>
                        <p class="text-sm leading-relaxed">
                            {!! nl2br(e($message->message)) !!}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Reply Form --}}
        @if($ticket->status !== 'closed')
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4">Post Reply as SuperAdmin</h3>
            <form action="{{ route('superadmin.support.reply', $ticket) }}" method="POST">
                @csrf
                <textarea name="message" rows="4" required placeholder="Type your response to the tenant..." class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all outline-none resize-none mb-4"></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-xl transition shadow-lg shadow-indigo-200 dark:shadow-none uppercase tracking-widest text-xs">
                        Submit Response
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>

    {{-- Info Sidebar --}}
    <div class="space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-6 shadow-sm">
            <h3 class="text-xs font-black uppercase tracking-widest text-slate-500 mb-4 pb-4 border-b border-slate-50 dark:border-slate-700">Tenant Info</h3>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center font-bold text-slate-600 dark:text-slate-300">
                        {{ substr($ticket->hotel->name ?? 'P', 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $ticket->hotel->name ?? 'Platform' }}</p>
                        <p class="text-[10px] text-slate-400 font-semibold uppercase">{{ $ticket->hotel->subdomain ?? 'master' }}.localhost</p>
                    </div>
                </div>
                <div class="pt-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Contact Person</p>
                    <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $ticket->user->name }}</p>
                    <p class="text-xs text-slate-500">{{ $ticket->user->email }}</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('superadmin.hotels.show', $ticket->hotel) }}" class="text-[10px] font-black text-indigo-500 hover:text-indigo-700 uppercase tracking-widest">View Hotel Details →</a>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-6 shadow-sm">
            <h3 class="text-xs font-black uppercase tracking-widest text-slate-500 mb-4 pb-4 border-b border-slate-50 dark:border-slate-700">Ticket Flags</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Priority</label>
                    <span class="text-sm font-black @if($ticket->priority === 'high') text-rose-500 @else text-slate-700 dark:text-white @endif uppercase">
                        {{ $ticket->priority }}
                    </span>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Issue Category</label>
                    <span class="text-sm font-black text-slate-700 dark:text-white uppercase">
                        {{ $ticket->category }}
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
