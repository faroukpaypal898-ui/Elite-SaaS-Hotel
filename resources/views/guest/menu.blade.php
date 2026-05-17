@extends('guest.layout')

@section('content')
<div class="animate-up">
    <div class="mb-6">
        <h2 class="font-black text-2xl text-slate-800">In-Room Dining</h2>
        <p class="text-slate-500 text-sm">Delicious food delivered to your door</p>
    </div>

    @foreach($restaurants as $restaurant)
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-1 h-6 bg-indigo-600 rounded-full"></div>
            <h3 class="font-black text-lg text-slate-800">{{ $restaurant->name }}</h3>
        </div>

        @foreach($restaurant->categories as $category)
        <div class="mb-6">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">{{ $category->name }}</h4>
            <div class="space-y-4">
                @foreach($category->items as $item)
                <div class="card flex justify-between items-center p-4">
                    <div class="flex-grow pr-4">
                        <div class="flex justify-between items-start">
                            <h5 class="font-bold text-slate-800">{{ $item->name }}</h5>
                            <span class="font-black text-indigo-600">${{ number_format($item->price, 2) }}</span>
                        </div>
                        <p class="text-[10px] text-slate-500 mt-1">{{ $item->description }}</p>
                    </div>
                    <form action="{{ route('guest.request-service', $session->token) }}" method="POST">
                        @csrf
                        <input type="hidden" name="service_type" value="Room Service Order">
                        <input type="hidden" name="notes" value="Order: {{ $item->name }}">
                        <button type="submit" class="w-10 h-10 bg-slate-900 text-white rounded-xl flex items-center justify-center hover:bg-indigo-600 transition">
                            <i class="fa-solid fa-plus text-xs"></i>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @endforeach

    @if($restaurants->isEmpty())
    <div class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-slate-100">
        <i class="fa-solid fa-utensils text-4xl text-slate-100 mb-4"></i>
        <p class="text-slate-400 font-bold">Restaurant service is currently unavailable.</p>
    </div>
    @endif
</div>
@endsection
