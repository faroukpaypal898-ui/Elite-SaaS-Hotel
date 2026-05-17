@extends('layouts.admin')

@section('title', 'New Purchase Order')

@section('content')
<div class="w-full" x-data="{ 
    items: [],
    suppliers: @js($suppliers),
    inventory: @js($items),
    selectedItemId: '',
    addItem() {
        if (!this.selectedItemId) return;
        let item = this.inventory.find(i => i.id == this.selectedItemId);
        if (item && !this.items.find(i => i.id == item.id)) {
            this.items.push({
                id: item.id,
                name: item.name,
                qty: 1,
                price: item.last_purchase_price || 0
            });
        }
        this.selectedItemId = '';
    },
    removeItem(index) {
        this.items.splice(index, 1);
    },
    get total() {
        return this.items.reduce((sum, item) => sum + (item.qty * item.price), 0);
    }
}">
    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-4xl font-black text-slate-800 dark:text-white tracking-tight">Create Purchase Order</h1>
        <p class="text-slate-500 mt-2">Issue a new request to your suppliers for inventory restock.</p>
    </div>

    <form action="{{ route('admin.inventory.purchase-orders.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Side: Order Details -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Supplier Selection -->
                <div class="bg-white dark:bg-slate-800 rounded-[40px] p-10 border border-slate-100 dark:border-slate-700 shadow-sm">
                    <h3 class="text-xl font-black text-slate-800 dark:text-white mb-8 flex items-center gap-3">
                        <i class="fa-solid fa-truck-field text-indigo-500"></i>
                        Select Supplier
                    </h3>
                    
                    <div class="space-y-4">
                        <label class="block">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Vendor Name</span>
                            <select name="supplier_id" class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 ring-indigo-500" required>
                                <option value="">Choose a supplier...</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }} ({{ $supplier->contact_person }})</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="bg-white dark:bg-slate-800 rounded-[40px] border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-slate-50 dark:border-slate-700 flex justify-between items-center bg-slate-50/30 dark:bg-slate-900/30">
                        <h3 class="font-black text-slate-800 dark:text-white uppercase tracking-widest text-xs">Order Items</h3>
                        
                        <div class="flex gap-3">
                            <select x-model="selectedItemId" class="bg-white dark:bg-slate-800 border-none rounded-xl text-xs font-bold px-4 py-2 focus:ring-2 ring-indigo-500">
                                <option value="">Select an item...</option>
                                <template x-for="inv in inventory" :key="inv.id">
                                    <option :value="inv.id" x-text="inv.name"></option>
                                </template>
                            </select>
                            <button type="button" @click="addItem()" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-700 transition">
                                Add Item
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50/50 dark:bg-slate-900/50">
                                <tr>
                                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Item Name</th>
                                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Quantity</th>
                                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Unit Price</th>
                                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Subtotal</th>
                                    <th class="px-8 py-4"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 dark:divide-slate-700">
                                <template x-for="(item, index) in items" :key="item.id">
                                    <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition">
                                        <td class="px-8 py-5">
                                            <div class="text-sm font-black text-slate-800 dark:text-white" x-text="item.name"></div>
                                            <input type="hidden" :name="'items['+index+'][id]'" :value="item.id">
                                        </td>
                                        <td class="px-8 py-5">
                                            <input type="number" :name="'items['+index+'][qty]'" x-model="item.qty" class="w-20 bg-slate-50 dark:bg-slate-900 border-none rounded-lg px-3 py-2 text-xs font-black text-center" min="1">
                                        </td>
                                        <td class="px-8 py-5">
                                            <input type="number" step="0.01" :name="'items['+index+'][price]'" x-model="item.price" class="w-24 bg-slate-50 dark:bg-slate-900 border-none rounded-lg px-3 py-2 text-xs font-black text-center">
                                        </td>
                                        <td class="px-8 py-5 text-right text-sm font-black text-slate-800 dark:text-white">
                                            $<span x-text="(item.qty * item.price).toFixed(2)"></span>
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            <button type="button" @click="removeItem(index)" class="text-rose-400 hover:text-rose-600 transition">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="items.length === 0">
                                    <td colspan="5" class="px-8 py-10 text-center text-slate-400 text-sm italic">No items added to the order yet.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Side: Summary & Action -->
            <div class="space-y-8">
                <div class="bg-slate-900 rounded-[40px] p-8 text-white relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl"></div>
                    <h4 class="font-black mb-8 uppercase tracking-widest text-xs flex items-center gap-2">
                        <i class="fa-solid fa-file-invoice text-indigo-400"></i>
                        Order Summary
                    </h4>
                    
                    <div class="space-y-4 mb-10">
                        <div class="flex justify-between items-center text-sm font-bold text-slate-400">
                            <span>Subtotal</span>
                            <span class="text-white">$<span x-text="total.toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-slate-400">
                            <span>Tax (0%)</span>
                            <span class="text-white">$0.00</span>
                        </div>
                        <div class="h-px bg-white/10 my-2"></div>
                        <div class="flex justify-between items-center">
                            <span class="font-black text-xs uppercase tracking-widest">Total Amount</span>
                            <span class="text-3xl font-black text-indigo-400 tracking-tighter">$<span x-text="total.toFixed(2)"></span></span>
                        </div>
                    </div>

                    <button type="submit" :disabled="items.length === 0" class="w-full py-5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-3xl shadow-xl shadow-indigo-500/20 uppercase tracking-widest text-xs transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        Create Draft Order
                    </button>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-[40px] p-8 border border-slate-100 dark:border-slate-700 shadow-sm">
                    <h4 class="font-black text-slate-800 dark:text-white mb-4 text-xs uppercase tracking-widest">Help & Info</h4>
                    <ul class="space-y-4">
                        <li class="flex gap-3 items-start text-xs text-slate-500 leading-relaxed">
                            <i class="fa-solid fa-circle-info text-indigo-400 mt-0.5"></i>
                            New orders are created in 'Draft' status. You must send them to the supplier manually.
                        </li>
                        <li class="flex gap-3 items-start text-xs text-slate-500 leading-relaxed">
                            <i class="fa-solid fa-circle-info text-indigo-400 mt-0.5"></i>
                            Once items are received, inventory levels will be updated automatically.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
