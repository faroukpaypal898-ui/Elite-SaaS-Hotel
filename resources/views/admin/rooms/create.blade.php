@extends('layouts.admin')

@section('title', __('rooms.add_room'))
@section('page_title', __('rooms.add_room'))

@section('content')
<div class="w-full bg-white dark:bg-slate-800 rounded-xl shadow-sm border dark:border-slate-700 p-8 transition-colors">
    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('rooms.room_name') }}</label>
                    <input type="text" name="name" placeholder="{{ __('rooms.room_name_placeholder') }}" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('rooms.base_price') }}</label>
                    <div class="relative">
                        <span class="absolute left-4 top-2 text-slate-400">$</span>
                        <input type="number" name="base_price" step="0.01" placeholder="0.00" class="w-full pl-8 pr-4 py-2 border dark:border-slate-700 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Branch</label>
                    <select name="branch_id" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition" required>
                        <option value="">Select Branch</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Amenities</label>
                    <select name="amenities[]" multiple class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition" size="4">
                        @foreach($amenities as $amenity)
                            <option value="{{ $amenity->id }}">{{ $amenity->name }}</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-500 mt-1">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('rooms.upload_images') }}</label>
                <input type="file" name="main_image" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 dark:text-white rounded-lg outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="text-[10px] text-slate-500 mt-1">{{ __('rooms.upload_main_desc') }}</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('rooms.images') }}</label>
                <input type="file" name="gallery[]" multiple class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 dark:text-white rounded-lg outline-none transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <p class="text-[10px] text-slate-500 mt-1">{{ __('rooms.upload_gallery_desc') }}</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">{{ __('common.description') }}</label>
                <textarea name="description" rows="4" placeholder="{{ __('rooms.description_placeholder') }}" class="w-full px-4 py-2 border dark:border-slate-700 dark:bg-slate-900 dark:text-white rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition"></textarea>
            </div>

            <div class="pt-4 border-t dark:border-slate-700 flex justify-end space-x-3">
                <a href="{{ route('admin.rooms.index') }}" class="px-6 py-2 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg transition font-medium">{{ __('common.cancel') }}</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2 rounded-lg shadow-md transition font-semibold">
                    {{ __('common.create') }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
