@props(['hotel', 'branch' => null])

@php
    $entity = $branch ?? $hotel;
    $contactInfo = is_array($entity->contact_info) ? $entity->contact_info : json_decode($entity->contact_info ?? '{}', true);
    $whatsapp = $contactInfo['whatsapp'] ?? ($entity->phone ?? null);
    $email = $entity->email ?? null;
    $address = $entity->address ?? null;
@endphp

<footer class="bg-slate-900 text-slate-300 py-16 border-t-4 border-[var(--primary-color)]">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            
            <!-- Brand & About -->
            <div class="col-span-1 md:col-span-1">
                @if($entity->logo)
                    <img src="{{ asset('storage/'.$entity->logo) }}" alt="{{ $entity->name }}" class="h-12 w-auto mb-6 brightness-0 invert">
                @else
                    <h2 class="text-2xl font-bold text-white mb-6" style="font-family: var(--font-heading, inherit);">
                        {{ $entity->name }}
                    </h2>
                @endif
                
                <p class="text-sm leading-relaxed text-slate-400 mb-6">
                    {{ Str::limit(strip_tags($entity->description ?? __('frontend.default_footer_desc')), 150) }}
                </p>
                
                <div class="flex gap-4">
                    @if(!empty($contactInfo['facebook']))
                        <a href="{{ $contactInfo['facebook'] }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-[var(--primary-color)] hover:text-white transition-colors">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    @endif
                    @if(!empty($contactInfo['instagram']))
                        <a href="{{ $contactInfo['instagram'] }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-[var(--primary-color)] hover:text-white transition-colors">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    @endif
                    @if(!empty($contactInfo['twitter']))
                        <a href="{{ $contactInfo['twitter'] }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-[var(--primary-color)] hover:text-white transition-colors">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    @endif
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-span-1">
                <h3 class="text-white font-bold mb-6 tracking-wider uppercase text-sm">{{ __('frontend.quick_links') }}</h3>
                <ul class="space-y-3 text-sm">
                    @php
                        $routePrefix = $branch ? 'branch.' : '';
                        $routeParams = $branch ? ['branch' => $branch->slug] : [];
                    @endphp
                    <li><a href="{{ route($routePrefix.'home', $routeParams) }}" class="hover:text-[var(--primary-color)] transition-colors">{{ __('frontend.home') }}</a></li>
                    <li><a href="{{ route($routePrefix.'rooms.index', $routeParams) }}" class="hover:text-[var(--primary-color)] transition-colors">{{ __('frontend.rooms') }}</a></li>
                    <li><a href="{{ route($routePrefix.'about', $routeParams) }}" class="hover:text-[var(--primary-color)] transition-colors">{{ __('frontend.about') }}</a></li>
                    <li><a href="{{ route($routePrefix.'contact', $routeParams) }}" class="hover:text-[var(--primary-color)] transition-colors">{{ __('frontend.contact') }}</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-span-1 md:col-span-2">
                <h3 class="text-white font-bold mb-6 tracking-wider uppercase text-sm">{{ __('frontend.contact_info') }}</h3>
                <ul class="space-y-4 text-sm">
                    @if($address)
                    <li class="flex items-start gap-4">
                        <i class="fa-solid fa-location-dot mt-1 text-[var(--primary-color)]"></i>
                        <span class="flex-1">{{ $address }}</span>
                    </li>
                    @endif
                    
                    @if($whatsapp)
                    <li class="flex items-center gap-4">
                        <i class="fa-solid fa-phone text-[var(--primary-color)]"></i>
                        <a href="tel:{{ $whatsapp }}" class="hover:text-white transition-colors">{{ $whatsapp }}</a>
                    </li>
                    @endif
                    
                    @if($email)
                    <li class="flex items-center gap-4">
                        <i class="fa-solid fa-envelope text-[var(--primary-color)]"></i>
                        <a href="mailto:{{ $email }}" class="hover:text-white transition-colors">{{ $email }}</a>
                    </li>
                    @endif
                </ul>
            </div>
            
        </div>
        
        <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ $entity->name }}. {{ __('frontend.all_rights_reserved') }}</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition-colors">{{ __('frontend.privacy_policy') }}</a>
                <a href="#" class="hover:text-white transition-colors">{{ __('frontend.terms_conditions') }}</a>
            </div>
        </div>
    </div>
</footer>
