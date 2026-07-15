@extends('layouts.app')

@section('title', __t('rating_title'))

@section('content')
<div x-data="ratingApp()" x-init="init()" class="min-h-[calc(100vh-4rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-6xl font-black mb-4">
                <span class="text-gradient">{{ __t('top_100') }}</span>
            </h1>
            <p class="text-gray-400 text-lg">
                {{ __t('rating_title') }}
            </p>
        </div>

        <!-- Простий пошук -->
        <div class="max-w-md mx-auto mb-8">
            <div class="relative">
                <input 
                    type="text"
                    x-model="searchQuery"
                    @input.debounce.300ms="searchCelebrities()"
                    placeholder="{{ __t('search') }}"
                    class="w-full glass rounded-xl px-6 py-4 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all"
                >
            </div>
        </div>

        <!-- Результати пошуку -->
        <template x-if="searchResults.length > 0">
            <div class="mb-8 glass rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-white/5 flex items-center gap-2">
                    <h3 class="text-lg font-semibold text-white">Результати пошуку</h3>
                    <span class="text-sm text-gray-500 ml-auto" x-text="searchResults.length + ' {{ __t('search_results') }}'"></span>
                </div>
                <div class="divide-y divide-white/5">
                    <template x-for="(celeb, index) in searchResults" :key="celeb.id">
                        <a :href="'/celebrity/' + celeb.id" class="flex items-center gap-4 p-4 hover:bg-white/5 transition-colors">
                            <span class="text-gray-500 font-bold w-8 text-center" x-text="index + 1"></span>
                            <img :src="celeb.photo_url || '/images/placeholder.jpg'" 
                                 class="w-12 h-12 rounded-full object-cover border-2 border-white/10">
                            <span class="flex-1 font-medium" x-text="celeb.name"></span>
                            <span class="text-purple-400 font-bold" x-text="celeb.elo_rating"></span>
                        </a>
                    </template>
                </div>
            </div>
        </template>

        <!-- Таблиця рейтингу -->
        <div class="glass rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/10 bg-white/5">
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-gray-500">#</th>
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider text-gray-500">{{ __t('celebrity') }}</th>
                            <th class="px-6 py-4 text-right text-xs uppercase tracking-wider text-gray-500">{{ __t('elo') }}</th>
                            <th class="px-6 py-4 text-right text-xs uppercase tracking-wider text-gray-500">{{ __t('wins_short') }}</th>
                            <th class="px-6 py-4 text-right text-xs uppercase tracking-wider text-gray-500">{{ __t('losses') }}</th>
                            <th class="px-6 py-4 text-right text-xs uppercase tracking-wider text-gray-500">{{ __t('win_rate') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <template x-for="(item, index) in rating" :key="item.id">
                            <tr 
                                class="hover:bg-white/5 transition-colors cursor-pointer"
                                @click="window.location.href = '/celebrity/' + item.id"
                            >
                                <td class="px-6 py-4">
                                    <span 
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-sm"
                                        :class="{
                                            'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30': item.position <= 3,
                                            'bg-gray-500/20 text-gray-400': item.position > 3 && item.position <= 10,
                                            'bg-gray-500/10 text-gray-500': item.position > 10
                                        }"
                                        x-text="item.position"
                                    >
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <img 
                                            :src="item.photo_url || '/images/placeholder.jpg'" 
                                            :alt="item.name"
                                            class="w-12 h-12 rounded-full object-cover border-2 border-white/10"
                                        >
                                        <span class="font-medium" x-text="item.name"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="font-bold text-purple-400" x-text="item.elo_rating"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-green-400" x-text="item.wins"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-red-400" x-text="item.losses"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <div class="w-16 h-1 bg-gray-700 rounded-full overflow-hidden">
                                            <div 
                                                class="h-full bg-gradient-to-r from-purple-500 to-blue-500 rounded-full transition-all duration-500"
                                                :style="'width: ' + item.win_rate + '%'"
                                            ></div>
                                        </div>
                                        <span class="text-sm font-medium" 
                                              :class="{
                                                  'text-green-400': item.win_rate > 60,
                                                  'text-yellow-400': item.win_rate >= 40 && item.win_rate <= 60,
                                                  'text-red-400': item.win_rate < 40
                                              }"
                                              x-text="item.win_rate + '%'">
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div x-show="loading" class="flex items-center justify-center py-12">
                <div class="flex flex-col items-center gap-4">
                    <div class="w-12 h-12 border-4 border-purple-500/20 border-t-purple-500 rounded-full animate-spin"></div>
                    <p class="text-gray-500 text-sm">{{ __t('loading') }}</p>
                </div>
            </div>

            <div x-show="!loading && rating.length === 0" class="text-center py-12 text-gray-500">
                {{ __t('no_data') }}
            </div>
        </div>

        <div class="mt-6 text-center text-xs text-gray-500">
            {{ __t('click_row') }}
        </div>
    </div>
</div>

@push('scripts')
<script>
function ratingApp() {
    return {
        rating: [],
        searchQuery: '',
        searchResults: [],
        loading: true,

        async init() {
            await this.loadRating();
        },

        async loadRating() {
            this.loading = true;
            try {
                const response = await fetch('/api/v1/rating');
                this.rating = await response.json();
            } catch (error) {
                console.error('Помилка:', error);
            } finally {
                this.loading = false;
            }
        },

        async searchCelebrities() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }

            try {
                const response = await fetch(`/api/v1/celebrities/search?q=${this.searchQuery}`);
                this.searchResults = await response.json();
            } catch (error) {
                console.error('Помилка:', error);
            }
        }
    }
}
</script>
@endpush
@endsection