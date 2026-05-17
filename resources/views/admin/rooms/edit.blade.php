@extends('layouts.admin')

@section('title', __('rooms.edit_room'))
@section('page_title', __('rooms.edit_room'))

@section('content')
<div class="w-full space-y-8">
    <!-- Room Info -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border dark:border-slate-700 p-8 transition-colors">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-6">{{ __('rooms.room_details') }}</h3>
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('rooms.room_name') }}</label>
                            <input type="text" name="name" value="{{ $room->name }}" class="w-full px-4 py-2 border dark:border-slate-700 rounded-lg dark:bg-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Branch</label>
                            <select name="branch_id" class="w-full px-4 py-2 border dark:border-slate-700 rounded-lg dark:bg-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id', $room->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Amenities</label>
                            <select name="amenities[]" multiple class="w-full px-4 py-2 border dark:border-slate-700 rounded-lg dark:bg-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition" size="4">
                                @foreach($amenities as $amenity)
                                    <option value="{{ $amenity->id }}" {{ in_array($amenity->id, old('amenities', $room->amenities->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $amenity->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-[10px] text-slate-500 mt-1">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('common.description') }}</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-2 border dark:border-slate-700 rounded-lg dark:bg-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 outline-none transition">{{ $room->description }}</textarea>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('rooms.upload_images') }}</label>
                            @if($room->main_image)
                            <div class="mb-4 relative group">
                                <img src="{{ asset('storage/'.$room->main_image) }}" class="w-full h-40 object-cover rounded-xl shadow-sm border dark:border-slate-700" alt="Cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-xl">
                                    <span class="text-white text-xs font-bold">{{ __('common.edit') }}</span>
                                </div>
                            </div>
                            @endif
                            <input type="file" name="main_image" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('rooms.upload_images') }}</label>
                            <input type="file" name="gallery[]" multiple class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        </div>
                    </div>
                </div>

                @if($room->images->count() > 0)
                <div class="pt-6 border-t dark:border-slate-700">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4">{{ __('rooms.images') }}</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($room->images as $image)
                        <div class="relative group aspect-square rounded-xl overflow-hidden border dark:border-slate-700 shadow-sm">
                            <img src="{{ asset('storage/'.$image->image_path) }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110" alt="Gallery">
                            <div class="absolute top-2 right-2 flex space-x-1 opacity-0 group-hover:opacity-100 transition">
                                <form action="{{ route('admin.rooms.images.destroy', [$room, $image]) }}" method="POST" onsubmit="return confirm('{{ __('common.delete') }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-600/90 text-white p-1.5 rounded-lg shadow-lg hover:bg-rose-700 transition">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="pt-4 border-t dark:border-slate-700 flex justify-end">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2 rounded-lg shadow-md transition font-semibold">
                        {{ __('common.update') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Variants Section -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border dark:border-slate-700 overflow-hidden transition-colors" x-data="{ open: false }">
        <div class="p-8 border-b dark:border-slate-700 flex justify-between items-center bg-slate-50 dark:bg-slate-900/50 transition-colors">
            <div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ __('rooms.variants') }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('rooms.variants_desc') }}</p>
            </div>
            <button @click="open = true" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg shadow-sm transition flex items-center space-x-2 text-sm">
                <i class="fa-solid fa-plus"></i>
                <span>{{ __('rooms.add_variant') }}</span>
            </button>
        </div>

        <!-- Add Variant Modal -->
        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" x-cloak>
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-xl max-w-md w-full p-8 transition-colors" @click.away="open = false">
                <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-6">{{ __('rooms.add_variant') }}</h3>
                <form action="{{ route('admin.rooms.variants.store', $room) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('common.name') }}</label>
                            <input type="text" name="name" placeholder="{{ __('rooms.variant_name_placeholder') }}" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 rounded-lg dark:text-white outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('bookings.adults') }}</label>
                                <input type="number" name="capacity_adults" value="2" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 rounded-lg dark:text-white outline-none focus:ring-2 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('bookings.children') }}</label>
                                <input type="number" name="capacity_children" value="0" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 rounded-lg dark:text-white outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('rooms.price_per_night') }}</label>
                                <input type="number" name="price" step="0.01" placeholder="0.00" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 rounded-lg dark:text-white outline-none focus:ring-2 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">{{ __('rooms.rooms') }}</label>
                                <input type="number" name="total_inventory" value="1" min="1" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 rounded-lg dark:text-white outline-none focus:ring-2 focus:ring-indigo-500" required title="{{ __('rooms.inventory_tooltip') }}">
                            </div>
                        </div>
                        <div class="pt-4 flex justify-end space-x-3">
                            <button type="button" @click="open = false" class="px-4 py-2 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg">{{ __('common.cancel') }}</button>
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold">{{ __('common.save') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 border-b dark:border-slate-700 text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 transition-colors">
                    <tr>
                        <th class="p-4 font-semibold">{{ __('common.name') }}</th>
                        <th class="p-4 font-semibold">{{ __('rooms.capacity') }}</th>
                        <th class="p-4 font-semibold">{{ __('rooms.availability') }}</th>
                        <th class="p-4 font-semibold">{{ __('rooms.price_per_night') }}</th>
                        <th class="p-4 font-semibold text-right">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y dark:divide-slate-700">
                    @forelse($room->variants as $variant)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition border-b dark:border-slate-700">
                        <td class="p-4">
                            <div class="font-medium text-slate-800 dark:text-white">{{ $variant->name }}</div>
                        </td>
                        <td class="p-4 text-slate-600 dark:text-slate-400 text-sm">
                            <i class="fa-solid fa-user-group text-slate-400 mr-1"></i> {{ $variant->capacity_adults }} {{ __('bookings.adults') }}
                        </td>
                        <td class="p-4 text-slate-600 dark:text-slate-400 text-sm">
                            <i class="fa-solid fa-door-open text-slate-400 mr-1"></i> {{ $variant->total_inventory }} {{ __('rooms.rooms') }}
                        </td>
                        <td class="p-4 text-slate-800 dark:text-slate-200 font-semibold">
                            ${{ number_format($variant->price, 2) }}
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex justify-end space-x-2">
                                <form action="{{ route('admin.variants.destroy', $variant) }}" method="POST" onsubmit="return confirm('{{ __('common.delete') }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-400 dark:text-slate-500 italic">{{ __('common.no_records') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
