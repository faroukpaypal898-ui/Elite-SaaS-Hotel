@props([
    'hotel' => null,
    'branch' => null,
    'action' => null,
    'subjects' => [],
])

@php
    $action ??= $branch
        ? route('branch.contact.submit', $branch->slug)
        : (\Illuminate\Support\Facades\Route::has('contact.submit') ? route('contact.submit') : url('/contact'));

    $defaultSubjects = [
        __('frontend.subject_reservation'),
        __('frontend.subject_event'),
        __('frontend.subject_feedback'),
        __('frontend.subject_other'),
    ];
    $subjects = !empty($subjects) ? $subjects : $defaultSubjects;
@endphp

<form method="POST" action="{{ $action }}"
      x-data="{ submitting: false }"
      @submit="submitting = true"
      {{ $attributes->merge(['class' => 'space-y-5']) }}>
    @csrf

    @if(session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-lg bg-rose-50 text-rose-700 text-sm">
            <ul class="list-disc ms-5 space-y-1">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">{{ __('frontend.your_name') }} *</label>
            <input type="text" name="name" required
                   value="{{ old('name', auth()->user()->name ?? '') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-[var(--primary-color)] focus:ring-1 focus:ring-[var(--primary-color)] outline-none transition">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">{{ __('frontend.email') }} *</label>
            <input type="email" name="email" required
                   value="{{ old('email', auth()->user()->email ?? '') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-[var(--primary-color)] focus:ring-1 focus:ring-[var(--primary-color)] outline-none transition">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">{{ __('frontend.phone') }}</label>
            <input type="tel" name="phone" value="{{ old('phone') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-[var(--primary-color)] focus:ring-1 focus:ring-[var(--primary-color)] outline-none transition">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">{{ __('frontend.subject') }} *</label>
            <select name="subject" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-[var(--primary-color)] focus:ring-1 focus:ring-[var(--primary-color)] outline-none transition bg-white">
                <option value="">{{ __('frontend.select_one') }}</option>
                @foreach($subjects as $s)
                    <option value="{{ $s }}" @selected(old('subject') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">{{ __('frontend.message') }} *</label>
        <textarea name="message" rows="5" required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-[var(--primary-color)] focus:ring-1 focus:ring-[var(--primary-color)] outline-none transition resize-y">{{ old('message') }}</textarea>
    </div>

    {{-- Honeypot --}}
    <input type="text" name="website" tabindex="-1" autocomplete="off"
           class="absolute opacity-0 pointer-events-none h-0 w-0" aria-hidden="true">

    <button type="submit"
            :disabled="submitting"
            class="w-full md:w-auto px-10 py-4 bg-[var(--primary-color)] text-white font-semibold uppercase tracking-wider hover:opacity-90 transition disabled:opacity-50 rounded-lg">
        <span x-show="!submitting">{{ __('frontend.send_message') }}</span>
        <span x-show="submitting" x-cloak>
            <i class="fa-solid fa-spinner fa-spin me-2"></i> {{ __('frontend.sending') }}
        </span>
    </button>
</form>
