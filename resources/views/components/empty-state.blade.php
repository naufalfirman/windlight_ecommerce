@props([
    'title'       => 'Nothing here yet',
    'description' => null,
    'icon'        => 'box',   // box | search | orders | users
    'action'      => null,    // url
    'actionLabel' => 'Get Started',
])

@php
    $iconPath = match($icon) {
        'search' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
        'orders' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        'users'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        default  => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center py-16 text-center px-4']) }}>
    <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-5">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}" />
        </svg>
    </div>
    <p class="text-base font-semibold text-gray-900 mb-1">{{ $title }}</p>
    @if($description)
        <p class="text-sm text-gray-500 max-w-xs">{{ $description }}</p>
    @endif
    @if($action)
        <a href="{{ $action }}"
           class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 active:scale-95 transition-all shadow-sm shadow-blue-200">
            {{ $actionLabel }}
        </a>
    @elseif($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
