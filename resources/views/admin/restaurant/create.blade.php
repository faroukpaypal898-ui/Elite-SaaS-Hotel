@extends('layouts.admin')

@section('title', 'Add Restaurant')

@section('content')
<div class="w-full">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="p-8">
            <h3 class="text-xl font-black text-slate-800 dark:text-white mb-6">Create New Restaurant</h3>
            
            <form action="{{ route('admin.restaurant.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Restaurant Name</label>
                            <input type="text" name="name" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-600 transition" placeholder="e.g. Blue Lagoon Fine Dining" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Branch (Optional)</label>
                            <select name="branch_id" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-600 transition">
                                <option value="">Global (All Branches)</option>
                                @foreach(\App\Models\Branch::all() as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Type</label>
                        <select name="type" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-600 transition">
                            <option value="Fine Dining">Fine Dining</option>
                            <option value="Buffet">Buffet</option>
                            <option value="Cafe">Cafe</option>
                            <option value="Pool Bar">Pool Bar</option>
                            <option value="Rooftop Lounge">Rooftop Lounge</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-600 transition" placeholder="Describe the culinary experience..."></textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-5 h-5 text-indigo-600 rounded-lg border-none bg-slate-100 focus:ring-0">
                        <label for="is_active" class="ml-3 text-sm font-bold text-slate-700 dark:text-slate-300">Active and visible to guests</label>
                    </div>

                    <div class="pt-4 flex gap-3">
                        <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition">
                            Save Restaurant
                        </button>
                        <a href="{{ route('admin.restaurant.index') }}" class="flex-1 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold py-3 rounded-xl text-center transition">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
