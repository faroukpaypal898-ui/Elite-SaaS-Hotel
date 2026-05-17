@extends('layouts.admin')

@section('title', 'Room Status')
@section('page_title', 'Room Status & Management')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach($rooms as $room)
        <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-xl border border-slate-100 dark:border-slate-700 overflow-hidden">
            <div class="p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight mb-1">{{ $room->name }}</h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $room->category?->name }}</p>
                    </div>
                    <div class="flex flex-col gap-2">
                        @php
                            $statusColors = [
                                'available' => 'bg-emerald-500',
                                'occupied' => 'bg-rose-500',
                                'out_of_order' => 'bg-slate-500',
                                'dirty' => 'bg-amber-500',
                                'clean' => 'bg-emerald-500',
                                'maintenance' => 'bg-blue-500',
                                'inspected' => 'bg-indigo-500'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[10px] font-black text-white uppercase {{ $statusColors[$room->operational_status] ?? 'bg-slate-400' }}">
                            {{ str_replace('_', ' ', $room->operational_status) }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-[10px] font-black text-white uppercase {{ $statusColors[$room->cleaning_status] ?? 'bg-slate-400' }}">
                            {{ $room->cleaning_status }}
                        </span>
                    </div>
                </div>

                <div class="space-y-4 pt-6 border-t border-slate-50 dark:border-slate-700">
                    <form action="{{ route('admin.front-office.room-status.update', $room) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        
                        <div class="grid grid-cols-2 gap-3">
                            @if($room->operational_status == 'out_of_order')
                                <input type="hidden" name="operational_status" value="available">
                                <input type="hidden" name="cleaning_status" value="dirty">
                                <button type="submit" class="col-span-2 bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">
                                    Set Available (Mark Dirty)
                                </button>
                            @else
                                <input type="hidden" name="operational_status" value="out_of_order">
                                <button type="submit" class="col-span-2 bg-rose-500 hover:bg-rose-600 text-white py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">
                                    Set Out of Order
                                </button>
                            @endif
                        </div>
                    </form>

                    <div class="flex gap-2">
                        @if($room->cleaning_status == 'dirty')
                            <form action="{{ route('admin.front-office.room-status.update', $room) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="cleaning_status" value="clean">
                                <button type="submit" class="w-full bg-amber-100 hover:bg-amber-200 text-amber-700 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">
                                    Mark Clean
                                </button>
                            </form>
                        @endif
                        
                        @if($room->cleaning_status == 'clean')
                             <form action="{{ route('admin.front-office.room-status.update', $room) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="cleaning_status" value="inspected">
                                <button type="submit" class="w-full bg-indigo-100 hover:bg-indigo-200 text-indigo-700 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all">
                                    Inspect
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
