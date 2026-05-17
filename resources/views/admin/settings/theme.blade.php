@extends('layouts.admin')

@section('title', 'Theme Settings')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Theme Settings</h1>
            <p class="text-sm text-slate-500">
                @if($branch)
                    Customizing appearance for branch: <span class="font-bold text-slate-700">{{ $branch->name }}</span>
                @else
                    Customizing default appearance for the hotel network.
                @endif
            </p>
        </div>
        
        <a href="{{ $branch ? route('branch.home', $branch->slug) : route('home') }}" target="_blank" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition flex items-center gap-2">
            <i class="fa-solid fa-eye"></i> Preview Live Site
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 border border-green-200">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.theme.update') }}" method="POST">
        @csrf
        
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-8">
            <h2 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">1. Select a Theme</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($themes as $theme)
                <label class="relative cursor-pointer group">
                    <input type="radio" name="theme_name" value="{{ $theme['id'] }}" class="peer sr-only" {{ $activeTheme == $theme['id'] ? 'checked' : '' }} onchange="updateDefaultColor('{{ $theme['default_color'] }}')">
                    <div class="border-2 rounded-xl overflow-hidden transition-all duration-200 peer-checked:border-indigo-600 peer-checked:ring-4 peer-checked:ring-indigo-100 border-slate-200 group-hover:border-slate-300">
                        <div class="h-40 bg-slate-100 relative">
                            <img src="{{ asset($theme['image']) }}" alt="{{ $theme['name'] }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">
                                <span class="text-white font-bold">{{ $theme['name'] }}</span>
                            </div>
                            
                            <div class="absolute top-3 right-3 w-6 h-6 rounded-full border-2 border-white bg-indigo-600 opacity-0 peer-checked:opacity-100 transition flex items-center justify-center shadow-lg">
                                <i class="fa-solid fa-check text-white text-xs"></i>
                            </div>
                        </div>
                        <div class="p-4 bg-white">
                            <p class="text-sm text-slate-600">{{ $theme['description'] }}</p>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-8">
            <h2 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">2. Brand Color</h2>
            
            <div class="flex items-start gap-8">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Primary Color</label>
                    <div class="flex items-center gap-4">
                        <input type="color" name="primary_color" id="primary_color_picker" value="{{ $primaryColor }}" class="w-14 h-14 rounded cursor-pointer border border-slate-200 p-1" onchange="document.getElementById('primary_color_text').value = this.value">
                        <input type="text" id="primary_color_text" value="{{ $primaryColor }}" class="w-32 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 uppercase" oninput="document.getElementById('primary_color_picker').value = this.value" pattern="^#[0-9A-Fa-f]{6}$" title="Hex color code, e.g. #C9A961">
                    </div>
                    <p class="text-sm text-slate-500 mt-2">This color will be used for buttons, links, and accents across your site.</p>
                </div>
                
                <!-- Color Presets -->
                <div class="flex-1 border-l border-slate-100 pl-8">
                    <label class="block text-sm font-medium text-slate-700 mb-3">Popular Presets</label>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" class="w-10 h-10 rounded-full border-2 border-white shadow-md transition hover:scale-110" style="background-color: #C9A961;" onclick="setColor('#C9A961')" title="Luxury Gold"></button>
                        <button type="button" class="w-10 h-10 rounded-full border-2 border-white shadow-md transition hover:scale-110" style="background-color: #f43f5e;" onclick="setColor('#f43f5e')" title="Boutique Rose"></button>
                        <button type="button" class="w-10 h-10 rounded-full border-2 border-white shadow-md transition hover:scale-110" style="background-color: #8B5A2B;" onclick="setColor('#8B5A2B')" title="Heritage Brown"></button>
                        <button type="button" class="w-10 h-10 rounded-full border-2 border-white shadow-md transition hover:scale-110" style="background-color: #0f172a;" onclick="setColor('#0f172a')" title="Slate Dark"></button>
                        <button type="button" class="w-10 h-10 rounded-full border-2 border-white shadow-md transition hover:scale-110" style="background-color: #2563eb;" onclick="setColor('#2563eb')" title="Ocean Blue"></button>
                        <button type="button" class="w-10 h-10 rounded-full border-2 border-white shadow-md transition hover:scale-110" style="background-color: #059669;" onclick="setColor('#059669')" title="Emerald Green"></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <button type="reset" class="px-6 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Reset</button>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium flex items-center gap-2">
                <i class="fa-solid fa-save"></i> Save Theme Settings
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function setColor(color) {
        document.getElementById('primary_color_picker').value = color;
        document.getElementById('primary_color_text').value = color;
    }
    
    function updateDefaultColor(color) {
        // Optional: you could auto-update color when a theme is picked, but user might hate losing their custom color.
        // Uncomment to enable:
        // setColor(color);
    }
</script>
@endpush
@endsection
