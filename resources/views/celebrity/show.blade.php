@extends('layouts.app')

@section('title', $celebrity->name)

@section('content')
<div x-data="celebrityApp()" x-init="init({{ $celebrity->id }})" class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4">
    <div class="max-w-4xl w-full">
        <div class="glass rounded-3xl overflow-hidden">
            <div class="relative h-[400px] md:h-[500px]">
                <img 
                    :src="celebrity.photo_url || '/images/placeholder.jpg'" 
                    :alt="celebrity.name"
                    class="w-full h-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                
                <div class="absolute top-6 right-6 glass rounded-2xl px-6 py-3">
                    <div class="text-xs text-gray-400 uppercase tracking-wider">{{ __t('position') }}</div>
                    <div class="text-3xl font-bold text-gradient" x-text="'#' + celebrity.position"></div>
                </div>

                <div class="absolute bottom-0 left-0 right-0 p-8">
                    <h1 class="text-4xl md:text-5xl font-black" x-text="celebrity.name"></h1>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="text-purple-400 text-xl font-bold" x-text="'ELO: ' + celebrity.elo_rating"></span>
                        <span class="text-gray-400">•</span>
                        <span class="text-green-400" x-text="celebrity.wins + ' {{ __t('wins_count') }}'"></span>
                        <span class="text-gray-400">•</span>
                        <span class="text-red-400" x-text="celebrity.losses + ' {{ __t('losses_count') }}'"></span>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center glass rounded-2xl p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">{{ __t('elo') }}</div>
                        <div class="text-2xl font-bold text-purple-400" x-text="celebrity.elo_rating"></div>
                    </div>
                    <div class="text-center glass rounded-2xl p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">{{ __t('wins_short') }}</div>
                        <div class="text-2xl font-bold text-green-400" x-text="celebrity.wins"></div>
                    </div>
                    <div class="text-center glass rounded-2xl p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">{{ __t('losses') }}</div>
                        <div class="text-2xl font-bold text-red-400" x-text="celebrity.losses"></div>
                    </div>
                    <div class="text-center glass rounded-2xl p-4">
                        <div class="text-xs text-gray-500 uppercase tracking-wider">{{ __t('win_rate') }}</div>
                        <div class="text-2xl font-bold text-blue-400" x-text="celebrity.win_rate + '%'"></div>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <a href="/{{ session('locale', 'uk') }}" class="inline-flex items-center gap-2 glass rounded-xl px-8 py-4 hover:bg-white/10 transition-all">
                        <i class="fas fa-arrow-left"></i>
                        {{ __t('back_to_vote') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function celebrityApp() {
    return {
        celebrity: {
            id: null,
            name: '',
            photo_url: null,
            elo_rating: 0,
            wins: 0,
            losses: 0,
            win_rate: 0,
            position: 0
        },

        async init(id) {
            try {
                const response = await fetch(`/api/v1/celebrity/${id}`);
                this.celebrity = await response.json();
            } catch (error) {
                console.error('Помилка:', error);
            }
        }
    }
}
</script>
@endpush
@endsection