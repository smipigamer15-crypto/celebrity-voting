@props(['celebrity', 'size' => 'normal', 'onclick' => null])

@php
    $sizes = [
        'small' => 'w-16 h-16',
        'normal' => 'w-24 h-24',
        'large' => 'w-32 h-32',
    ];
@endphp

<div 
    class="relative group cursor-pointer transition-all duration-300 hover:scale-105"
    {{ $attributes->merge(['onclick' => $onclick]) }}
>
    <div class="relative rounded-2xl overflow-hidden glass">
        <img 
            src="{{ $celebrity->photo_url ?? '/images/placeholder.jpg' }}" 
            alt="{{ $celebrity->name }}"
            class="{{ $sizes[$size] ?? $sizes['normal'] }} object-cover"
        >
        
        <!-- Глоу ефект при наведенні -->
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-gradient-to-t from-purple-500/20 to-transparent"></div>
        
        <!-- Ім'я -->
        @if($size !== 'small')
            <div class="absolute bottom-0 left-0 right-0 p-2 bg-gradient-to-t from-black to-transparent">
                <p class="text-xs font-semibold text-center truncate">{{ $celebrity->name }}</p>
                <p class="text-[10px] text-center text-purple-400">{{ $celebrity->elo_rating }}</p>
            </div>
        @endif
    </div>
</div>