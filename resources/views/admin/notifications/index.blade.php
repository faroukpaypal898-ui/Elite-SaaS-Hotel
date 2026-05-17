@extends('layouts.admin')

@section('title', __('notifications.notifications'))
@section('page_title', __('notifications.all_notifications'))

@section('content')
<div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden transition-colors">
    <div class="p-4 border-b dark:border-slate-700 flex justify-between items-center bg-slate-50 dark:bg-slate-800">
        <h2 class="font-bold text-slate-800 dark:text-white">{{ __('notifications.your_notifications') }}</h2>
        @if(auth()->user()->unreadNotifications->count() > 0)
        <form action="{{ route('admin.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                {{ __('notifications.mark_all_read') }}
            </button>
        </form>
        @endif
    </div>

    <div class="divide-y divide-slate-100 dark:divide-slate-700">
        @forelse($notifications as $notification)
        <div class="p-4 flex items-start gap-4 {{ $notification->read_at ? 'bg-white dark:bg-slate-800' : 'bg-indigo-50/50 dark:bg-indigo-900/10' }} transition-colors">
            
            <div class="mt-1">
                @if(($notification->data['type'] ?? '') == 'new_booking')
                    <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                @elseif(($notification->data['type'] ?? '') == 'cancellation_request')
                    <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 flex items-center justify-center">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                @elseif(($notification->data['type'] ?? '') == 'payment_received')
                    <div class="w-10 h-10 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>
                @elseif(($notification->data['type'] ?? '') == 'status_updated')
                    <div class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <i class="fa-solid fa-rotate"></i>
                    </div>
                @else
                    <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                @endif
            </div>

            <div class="flex-1">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-3">
                        <h4 class="font-bold text-slate-800 dark:text-white text-base">{{ $notification->data['title'] ?? __('notifications.notification') }}</h4>
                        @if(!$notification->read_at)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-black bg-indigo-600 text-white uppercase tracking-tighter">{{ __('notifications.new') }}</span>
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                    
                    @if(isset($notification->data['email']))
                    <p class="text-xs text-slate-500 mt-2"><i class="fa-regular fa-envelope mr-1"></i> {{ $notification->data['email'] }}</p>
                    @endif
                </div>
                <div class="text-right flex flex-col items-end">
                    <span class="text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap"><i class="fa-regular fa-clock mr-1"></i>{{ $notification->created_at->diffForHumans() }}</span>
                    
                    @if(!$notification->read_at)
                    <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="text-xs text-indigo-600 dark:text-indigo-400 font-bold uppercase tracking-wider hover:underline">{{ __('notifications.mark_as_read') }}</button>
                    </form>
                    @endif
                </div>
                </div>

                @if(isset($notification->data['url']) && $notification->data['url'])
                <div class="mt-3">
                    <a href="{{ $notification->data['url'] }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 font-medium transition flex items-center">
                        {{ __('notifications.view_details') }} <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>
                @endif
            </div>
            
        </div>
        @empty
        <div class="p-8 text-center text-slate-500 dark:text-slate-400">
            <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-regular fa-bell-slash text-2xl text-slate-400"></i>
            </div>
            <p class="text-lg font-medium text-slate-800 dark:text-white mb-1">{{ __('notifications.no_notifications') }}</p>
            <p class="text-sm">{{ __('notifications.no_notifications_desc') }}</p>
        </div>
        @endforelse
    </div>
    
    @if($notifications->hasPages())
    <div class="p-4 border-t dark:border-slate-700">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
