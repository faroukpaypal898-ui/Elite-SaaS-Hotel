@extends('layouts.admin')

@section('title', 'Channel Manager')
@section('page_title', 'OTA Connectivity Hub')

@section('content')
<div class="space-y-8">
    <!-- Channel Connections -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($channels as $channel)
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border dark:border-slate-700 overflow-hidden group hover:shadow-md transition duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-slate-50 dark:bg-slate-900 rounded-xl flex items-center justify-center border dark:border-slate-700">
                        <i class="fa-solid fa-tower-broadcast text-indigo-500 text-xl"></i>
                    </div>
                    @if($settings->has($channel->id))
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-600 border border-emerald-100">Connected</span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-50 text-slate-400 border border-slate-100">Disconnected</span>
                    @endif
                </div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-1">{{ $channel->name }}</h3>
                <p class="text-xs text-slate-500 mb-6">Synchronize rates and availability with {{ $channel->name }}.</p>
                
                <form action="{{ route('admin.channel-manager.settings.update') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="channel_id" value="{{ $channel->id }}">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Hotel ID ({{ $channel->name }})</label>
                        <input type="text" name="channel_hotel_id" value="{{ $settings->get($channel->id)->channel_hotel_id ?? '' }}" placeholder="Enter ID..." class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900 border dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none transition">
                    </div>
                    <button type="submit" class="w-full bg-slate-900 dark:bg-indigo-600 text-white py-2 rounded-lg text-xs font-bold hover:bg-slate-800 dark:hover:bg-indigo-700 transition">
                        Update Connection
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Mapping Grid -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border dark:border-slate-700 overflow-hidden">
        <div class="p-8 border-b dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/50">
            <div>
                <h3 class="text-xl font-bold text-slate-800 dark:text-white">Room Mapping</h3>
                <p class="text-sm text-slate-500 mt-1">Map your internal room variants to external OTA room types.</p>
            </div>
            <button onclick="document.getElementById('addMappingModal').classList.remove('hidden')" class="bg-indigo-600 text-white px-6 py-2 rounded-xl text-sm font-bold shadow-lg shadow-indigo-500/20 hover:bg-indigo-700 transition">
                <i class="fa-solid fa-plus mr-2"></i> Add Mapping
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 dark:bg-slate-900/80 border-b dark:border-slate-700 text-[10px] uppercase font-bold text-slate-400">
                    <tr>
                        <th class="p-6 text-left">Internal Room Variant</th>
                        <th class="p-6 text-left">Channel</th>
                        <th class="p-6 text-left">External Room ID</th>
                        <th class="p-6 text-left">Status</th>
                        <th class="p-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y dark:divide-slate-700">
                    @forelse($mappings as $mapping)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <td class="p-6">
                            <div class="font-bold text-slate-800 dark:text-white">{{ $mapping->variant->room->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $mapping->variant->name }}</div>
                        </td>
                        <td class="p-6">
                            <span class="inline-flex items-center space-x-2 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 px-3 py-1 rounded-full text-[10px] font-bold">
                                <i class="fa-solid fa-globe"></i>
                                <span>{{ $mapping->channel->name }}</span>
                            </span>
                        </td>
                        <td class="p-6 font-mono text-xs text-slate-600 dark:text-slate-400">
                            {{ $mapping->external_room_id }}
                        </td>
                        <td class="p-6">
                            <span class="flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-[10px] font-bold text-emerald-600">Syncing</span>
                            </span>
                        </td>
                        <td class="p-6 text-right">
                            <form action="{{ route('admin.channel-manager.mappings.destroy', $mapping) }}" method="POST" onsubmit="return confirm('Disconnect this room?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-300 hover:text-rose-500 transition">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center">
                            <div class="text-slate-300 mb-4"><i class="fa-solid fa-link-slash text-4xl"></i></div>
                            <div class="text-sm font-bold text-slate-400">No active mappings</div>
                            <p class="text-xs text-slate-400 mt-1">Connect your rooms to OTAs to start syncing.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Mapping Modal -->
<div id="addMappingModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden border dark:border-slate-700 animate-in fade-in zoom-in duration-300">
        <div class="p-8 border-b dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white">New Room Mapping</h3>
            <p class="text-sm text-slate-500 mt-1">Connect a room variant to an external channel.</p>
        </div>
        <form action="{{ route('admin.channel-manager.mappings.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Internal Variant</label>
                    <select name="room_variant_id" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                        @foreach($variants as $variant)
                        <option value="{{ $variant->id }}">{{ $variant->room->name }} - {{ $variant->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Target Channel</label>
                    <select name="channel_id" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                        @foreach($channels as $channel)
                        <option value="{{ $channel->id }}">{{ $channel->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">External Room ID (OTA)</label>
                <input type="text" name="external_room_id" placeholder="e.g. 5621487" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                <p class="text-[10px] text-slate-500 mt-2">Find this ID in your Booking.com or Expedia extranet.</p>
            </div>

            <div class="pt-6 flex items-center justify-end space-x-4">
                <button type="button" onclick="document.getElementById('addMappingModal').classList.add('hidden')" class="px-6 py-3 text-sm font-bold text-slate-400 hover:text-slate-600 transition">Cancel</button>
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl text-sm font-bold shadow-lg shadow-indigo-500/20 hover:bg-indigo-700 transition">
                    Activate Sync
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
