@extends('layouts.admin')

@section('title', $restaurant->name . ' - Menu')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-black text-slate-800 dark:text-white">{{ $restaurant->name }} Menu</h3>
        <p class="text-slate-500 text-sm">Manage categories and menu items</p>
    </div>
    <button onclick="document.getElementById('category-modal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition">
        <i class="fa-solid fa-plus mr-2"></i> Add Category
    </button>
</div>

<div class="space-y-8">
    @forelse($categories as $category)
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
            <h4 class="font-black text-slate-800 dark:text-white uppercase tracking-wider text-sm">{{ $category->name }}</h4>
            <button onclick="openItemModal({{ $category->id }}, '{{ $category->name }}')" class="text-indigo-600 hover:text-indigo-700 text-xs font-bold">
                <i class="fa-solid fa-circle-plus mr-1"></i> Add Item
            </button>
        </div>
        <div class="p-0">
            <table class="w-full text-left">
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($category->items as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($item->image)
                                <img src="{{ asset('storage/'.$item->image) }}" class="w-10 h-10 rounded-lg object-cover mr-4">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-400 mr-4">
                                    <i class="fa-solid fa-bowl-food"></i>
                                </div>
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $item->name }}</p>
                                    <p class="text-[10px] text-slate-500 line-clamp-1">{{ $item->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-black text-slate-800 dark:text-white">
                            ${{ number_format($item->price, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $item->is_available ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                {{ $item->is_available ? 'In Stock' : 'Out of Stock' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.restaurant.menu.item.destroy', $item) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-rose-600 transition" onclick="return confirm('Delete this item?')">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @empty
    <div class="text-center py-20 bg-white dark:bg-slate-800 rounded-3xl border-2 border-dashed border-slate-200 dark:border-slate-700">
        <i class="fa-solid fa-utensils text-4xl text-slate-200 mb-4"></i>
        <p class="text-slate-500 font-bold">No categories yet. Start by adding one!</p>
    </div>
    @endforelse
</div>

<!-- Category Modal -->
<div id="category-modal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
        <form action="{{ route('admin.restaurant.menu.category.store', $restaurant) }}" method="POST">
            @csrf
            <div class="p-8">
                <h3 class="text-xl font-black text-slate-800 dark:text-white mb-6">Add New Category</h3>
                <input type="text" name="name" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm mb-6" placeholder="e.g. Appetizers" required>
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white font-bold py-3 rounded-xl">Save</button>
                    <button type="button" onclick="document.getElementById('category-modal').classList.add('hidden')" class="flex-1 bg-slate-100 text-slate-700 font-bold py-3 rounded-xl">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Item Modal -->
<div id="item-modal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
        <form id="item-form" method="POST">
            @csrf
            <div class="p-8">
                <h3 class="text-xl font-black text-slate-800 dark:text-white mb-2">Add Item</h3>
                <p id="modal-category-name" class="text-indigo-600 text-xs font-bold uppercase mb-6"></p>
                
                <div class="space-y-4">
                    <input type="text" name="name" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm" placeholder="Item Name" required>
                    <textarea name="description" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm" placeholder="Description"></textarea>
                    <input type="number" name="price" step="0.01" class="w-full bg-slate-50 dark:bg-slate-900 border-none rounded-xl px-4 py-3 text-sm" placeholder="Price ($)" required>
                </div>

                <div class="mt-8 flex gap-3">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white font-bold py-3 rounded-xl">Save Item</button>
                    <button type="button" onclick="document.getElementById('item-modal').classList.add('hidden')" class="flex-1 bg-slate-100 text-slate-700 font-bold py-3 rounded-xl">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openItemModal(categoryId, categoryName) {
    const modal = document.getElementById('item-modal');
    const form = document.getElementById('item-form');
    const catNameDisplay = document.getElementById('modal-category-name');
    
    form.action = `/admin/restaurant/menu/category/${categoryId}/item`;
    catNameDisplay.innerText = categoryName;
    modal.classList.remove('hidden');
}
</script>
@endsection
