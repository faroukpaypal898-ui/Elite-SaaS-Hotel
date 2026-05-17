@extends('layouts.admin')

@section('title', 'Guest Messaging Hub')

@section('content')
<div class="p-6 space-y-6 h-[calc(100vh-5rem)] flex flex-col">
    <div>
        <p class="text-sm text-slate-500 font-medium uppercase tracking-wider">{{ __('Operations Division') }}</p>
        <h1 class="text-2xl font-bold text-slate-800">{{ __('Guest Messaging Hub') }}</h1>
    </div>

    <div class="flex-1 bg-white rounded-2xl shadow-sm border border-slate-100 flex overflow-hidden min-h-[500px]">
        
        <!-- Sidebar: Active Sessions -->
        <div class="w-1/3 border-r border-slate-100 flex flex-col bg-slate-50">
            <div class="p-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800 flex justify-between items-center">
                    {{ __('Active Guests') }}
                    <span class="bg-indigo-100 text-indigo-700 text-[10px] px-2 py-1 rounded-full">{{ $activeSessions->count() }}</span>
                </h3>
            </div>
            <div class="overflow-y-auto flex-1 p-2 space-y-1">
                @forelse($activeSessions as $session)
                <a href="{{ route('admin.front-office.messaging.index', ['session_id' => $session->id]) }}" 
                   class="block p-3 rounded-xl transition {{ ($currentSession && $currentSession->id == $session->id) ? 'bg-white shadow-sm border border-indigo-100' : 'hover:bg-slate-100 border border-transparent' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold uppercase flex-shrink-0">
                            {{ substr($session->booking->user->name ?? 'G', 0, 2) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-slate-800 truncate">{{ $session->booking->user->name ?? 'Guest' }}</p>
                            <p class="text-[10px] text-slate-500 truncate">Room: {{ $session->booking->variant->name ?? 'Unassigned' }}</p>
                        </div>
                        <div class="text-[10px] text-slate-400 whitespace-nowrap">
                            {{ $session->last_activity_at ? $session->last_activity_at->diffForHumans(null, true, true) : '' }}
                        </div>
                    </div>
                </a>
                @empty
                <div class="p-6 text-center text-slate-400">
                    <i class="fa-solid fa-ghost text-3xl mb-2 opacity-50 block"></i>
                    <p class="text-sm">No active chat sessions.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Main Chat Area -->
        <div class="w-2/3 flex flex-col bg-white">
            @if($currentSession)
                <!-- Chat Header -->
                <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white shadow-sm z-10 relative">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold uppercase text-lg">
                            {{ substr($currentSession->booking->user->name ?? 'G', 0, 2) }}
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-800">{{ $currentSession->booking->user->name ?? 'Guest' }}</h2>
                            <p class="text-xs text-emerald-600 font-medium flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span> Online (Booking #{{ $currentSession->booking->booking_number }})
                            </p>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('admin.bookings.show', $currentSession->booking_id) }}" class="px-4 py-2 bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs font-bold rounded-lg border border-slate-200 transition">
                            <i class="fa-solid fa-file-invoice"></i> View Folio
                        </a>
                    </div>
                </div>

                <!-- Messages -->
                <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-slate-50/50" id="chat-container">
                    @forelse($messages as $msg)
                        @if($msg->sender_type === 'guest')
                            <div class="flex items-end gap-2 max-w-[80%]">
                                <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 text-[10px] font-bold flex-shrink-0">
                                    {{ substr($currentSession->booking->user->name ?? 'G', 0, 1) }}
                                </div>
                                <div>
                                    <div class="bg-white p-3 rounded-2xl rounded-bl-none shadow-sm border border-slate-100 text-sm text-slate-700">
                                        {{ $msg->message }}
                                    </div>
                                    <div class="text-[9px] text-slate-400 mt-1 ml-1">{{ $msg->created_at->format('H:i A') }}</div>
                                </div>
                            </div>
                        @else
                            <div class="flex items-end justify-end gap-2 max-w-[80%] ml-auto">
                                <div class="text-right">
                                    <div class="bg-indigo-600 text-white p-3 rounded-2xl rounded-br-none shadow-sm shadow-indigo-200 text-sm">
                                        {{ $msg->message }}
                                    </div>
                                    <div class="text-[9px] text-slate-400 mt-1 mr-1">
                                        {{ $msg->created_at->format('H:i A') }}
                                        <i class="fa-solid fa-check-double {{ $msg->read_at ? 'text-indigo-400' : 'text-slate-300' }} ml-1"></i>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty') }}
                        <div class="flex justify-center items-center h-full">
                            <div class="text-center text-slate-400 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm max-w-sm">
                                <i class="fa-solid fa-comments text-4xl mb-3 text-indigo-200"></i>
                                <h4 class="font-bold text-slate-600">{{ __('Start the conversation') }}</h4>
                                <p class="text-xs mt-1">{{ __('Send a welcome message or pre-arrival instructions to the guest to initiate contact.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="flex justify-center items-center h-full">
                            <div class="text-center text-slate-400 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm max-w-sm">
                                <i class="fa-solid fa-comments text-4xl mb-3 text-indigo-200"></i>
                                <h4 class="font-bold text-slate-600">{{ __('No messages yet') }}</h4>
                                <p class="text-xs mt-1">{{ __('Start chatting with the guest.') }}</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Input Area -->
                <div class="p-4 border-t border-slate-100 bg-white">
                    <form action="{{ route('admin.front-office.messaging.reply', $currentSession->id) }}" method="POST" class="flex gap-3">
                        @csrf
                        <button type="button" class="w-12 h-12 rounded-xl bg-slate-50 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200 transition flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-paperclip"></i>
                        </button>
                        <input type="text" name="message" class="flex-1 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="{{ __('Type your message to the guest...') }}" autocomplete="off" required>
                        <button type="submit" class="w-12 h-12 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 shadow-md shadow-indigo-200 transition flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
                
                <script>
                    // Auto-scroll chat to bottom
                    document.addEventListener("DOMContentLoaded", function() {
                        const container = document.getElementById('chat-container');
                        if(container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    });
                </script>
            @else
                <div class="flex justify-center items-center h-full bg-slate-50/50">
                    <div class="text-center text-slate-400">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-200">
                            <i class="fa-solid fa-inbox text-3xl text-slate-300"></i>
                        </div>
                        <h4 class="font-bold text-slate-600 text-lg">{{ __('No Conversation Selected') }}</h4>
                        <p class="text-sm mt-1 max-w-xs mx-auto">{{ __('Select a guest from the active sessions list on the left to view messages or start a new chat.') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
