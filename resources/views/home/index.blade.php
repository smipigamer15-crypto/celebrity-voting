@extends('layouts.app')

@section('title', __t('voting_title'))

@section('content')
<div x-data="votingApp()" x-init="init()" style="min-height: calc(100vh - 4rem); display: flex; flex-direction: column;">
    
    <!-- Статистика -->
    <div style="max-width: 1200px; margin: 0 auto; padding: 16px 20px; width: 100%;">
        <div style="display: flex; justify-content: center; gap: 20px; backdrop-filter: blur(20px); background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 12px;">
            <div style="text-align: center;">
                <div style="font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px;">
                    🏆 {{ __t('wins') }}
                </div>
                <div style="font-size: 22px; font-weight: 700; background: linear-gradient(135deg, #8b5cf6, #ec4899, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;" x-text="stats.wins">0</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px;">
                    🔥 {{ __t('streak') }}
                </div>
                <div style="font-size: 22px; font-weight: 700; color: #8b5cf6;" x-text="stats.streak">0</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px;">
                    📊 {{ __t('total') }}
                </div>
                <div style="font-size: 22px; font-weight: 700; color: #60a5fa;" x-text="stats.total">0</div>
            </div>
        </div>
    </div>

    <!-- Арена голосування -->
    <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 16px 10px;">
        <template x-if="loading">
            <div style="display: flex; flex-direction: column; align-items: center; gap: 16px;">
                <div style="width: 50px; height: 50px; border: 4px solid rgba(139, 92, 246, 0.2); border-top-color: #8b5cf6; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                <p style="color: #6b7280; font-size: 14px;">{{ __t('loading') }}</p>
            </div>
        </template>

        <template x-if="!loading && celebrity1 && celebrity2">
            <div style="width: 100%; max-width: 1200px;">
                <!-- ГОЛОВНЕ: картки в ряд (flex row) - НА ВСІХ ЕКРАНАХ -->
                <div style="display: flex; flex-direction: row; align-items: center; justify-content: center; gap: 12px; width: 100%;">
                    
                    <!-- Ліва картка -->
                    <div style="flex: 1; max-width: 450px; min-width: 0; width: 100%;">
                        <div 
                            @click="vote(celebrity1.id, celebrity2.id)"
                            style="cursor: pointer; transition: all 0.5s ease;"
                            :style="selected === celebrity1.id ? 'transform: scale(1.05);' : ''"
                            class="celebrity-card"
                        >
                            <div class="celebrity-image-wrapper">
                                <img 
                                    :src="celebrity1.photo_url || '/images/placeholder.jpg'" 
                                    :alt="celebrity1.name"
                                    class="celebrity-image"
                                    :style="selected === celebrity1.id ? 'brightness: 1.1;' : ''"
                                >
                                
                                <div 
                                    x-show="selected && selected !== celebrity1.id"
                                    style="position: absolute; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); transition: all 0.5s ease;"
                                ></div>

                                <div class="celebrity-name">
                                    <h2 style="font-size: 18px; font-weight: 600; color: white;" x-text="celebrity1.name"></h2>
                                    <p style="font-size: 12px; color: #9ca3af;">{{ __t('elo') }}: <span x-text="celebrity1.elo_rating"></span></p>
                                </div>

                                <div 
                                    x-show="selected === celebrity1.id"
                                    class="winner-overlay"
                                >
                                    <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(0, 255, 136, 0.2); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; border: 4px solid #00ff88; animation: pulse 2s infinite;">
                                        <span style="font-size: 30px; color: #00ff88;">✓</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- VS -->
                    <div style="flex-shrink: 0; display: flex; align-items: center; justify-content: center; padding: 0 4px;">
                        <div style="position: relative;">
                            <div style="width: 50px; height: 50px; border-radius: 50%; backdrop-filter: blur(20px); background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; animation: float 6s ease-in-out infinite;">
                                <span class="vs-text">VS</span>
                            </div>
                            <div style="position: absolute; inset: 0; border-radius: 50%; background: rgba(139, 92, 246, 0.2); filter: blur(24px); animation: pulse 2s infinite;"></div>
                        </div>
                    </div>

                    <!-- Права картка -->
                    <div style="flex: 1; max-width: 450px; min-width: 0; width: 100%;">
                        <div 
                            @click="vote(celebrity2.id, celebrity1.id)"
                            style="cursor: pointer; transition: all 0.5s ease;"
                            :style="selected === celebrity2.id ? 'transform: scale(1.05);' : ''"
                            class="celebrity-card"
                        >
                            <div class="celebrity-image-wrapper">
                                <img 
                                    :src="celebrity2.photo_url || '/images/placeholder.jpg'" 
                                    :alt="celebrity2.name"
                                    class="celebrity-image"
                                    :style="selected === celebrity2.id ? 'brightness: 1.1;' : ''"
                                >
                                
                                <div 
                                    x-show="selected && selected !== celebrity2.id"
                                    style="position: absolute; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); transition: all 0.5s ease;"
                                ></div>

                                <div class="celebrity-name">
                                    <h2 style="font-size: 18px; font-weight: 600; color: white;" x-text="celebrity2.name"></h2>
                                    <p style="font-size: 12px; color: #9ca3af;">{{ __t('elo') }}: <span x-text="celebrity2.elo_rating"></span></p>
                                </div>

                                <div 
                                    x-show="selected === celebrity2.id"
                                    class="winner-overlay"
                                >
                                    <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(0, 255, 136, 0.2); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; border: 4px solid #00ff88; animation: pulse 2s infinite;">
                                        <span style="font-size: 30px; color: #00ff88;">✓</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 20px; color: #6b7280; font-size: 13px; animation: pulse 2s infinite;">
                    <span x-show="!selected">{{ __t('select_winner') }}</span>
                    <span x-show="selected" style="color: #34d399;">{{ __t('vote_counted') }}</span>
                </div>
            </div>
        </template>
    </div>
</div>

<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.celebrity-card {
    cursor: pointer;
    transition: all 0.3s ease;
}

.celebrity-card:hover {
    transform: scale(1.02);
}

.celebrity-image-wrapper {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
    transition: all 0.3s ease;
}

.celebrity-card:hover .celebrity-image-wrapper {
    border-color: rgba(102, 126, 234, 0.5);
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.2);
}

.celebrity-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    display: block;
}

.celebrity-name {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 16px;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
    text-align: center;
}

.vs-text {
    font-size: 28px;
    font-weight: 900;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.winner-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 255, 136, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(2px);
}

/* Адаптивність - картки завжди поруч */
@media (max-width: 768px) {
    .celebrity-image {
        height: 220px;
    }
    .vs-text {
        font-size: 18px;
    }
    .celebrity-name h2 {
        font-size: 14px !important;
    }
    .celebrity-name p {
        font-size: 10px !important;
    }
    div[style*="width: 50px"] {
        width: 40px !important;
        height: 40px !important;
    }
    div[style*="gap: 12px"] {
        gap: 8px !important;
    }
    .celebrity-image-wrapper {
        border-radius: 12px;
    }
}

@media (max-width: 480px) {
    .celebrity-image {
        height: 160px;
    }
    .vs-text {
        font-size: 14px;
    }
    .celebrity-name h2 {
        font-size: 12px !important;
    }
    .celebrity-name p {
        font-size: 9px !important;
    }
    .celebrity-name {
        padding: 10px;
    }
    div[style*="width: 50px"] {
        width: 30px !important;
        height: 30px !important;
    }
    div[style*="gap: 12px"] {
        gap: 4px !important;
    }
    .winner-overlay div {
        width: 40px !important;
        height: 40px !important;
    }
    .winner-overlay span {
        font-size: 20px !important;
    }
}
</style>

@push('scripts')
<script>
function votingApp() {
    return {
        celebrity1: null,
        celebrity2: null,
        selected: null,
        loading: true,
        stats: {
            wins: 0,
            losses: 0,
            streak: 0,
            total: 0
        },

        init() {
            this.loadPair();
        },

        async loadPair() {
            this.loading = true;
            this.selected = null;
            
            try {
                const response = await fetch('/api/v1/pair');
                const data = await response.json();
                
                if (data.error) {
                    console.error(data.error);
                    return;
                }
                
                this.celebrity1 = data.celebrity1;
                this.celebrity2 = data.celebrity2;
            } catch (error) {
                console.error('Помилка завантаження:', error);
            } finally {
                this.loading = false;
            }
        },

        async vote(winnerId, loserId) {
            if (this.selected) return;
            
            this.selected = winnerId;
            
            try {
                const response = await fetch('/api/v1/vote', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        winner_id: winnerId,
                        loser_id: loserId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.stats.wins++;
                    this.stats.streak++;
                    this.stats.total++;
                    
                    this.showNotification('✓ ' + data.winner.name + ' {{ __t('wins') }}!');
                    
                    setTimeout(() => {
                        this.loadPair();
                    }, 600);
                } else {
                    this.selected = null;
                    this.showNotification(data.error || '{{ __t('vote_error') }}', 'error');
                }
            } catch (error) {
                this.selected = null;
                this.showNotification('{{ __t('vote_error') }}', 'error');
                console.error('Помилка:', error);
            }
        },

        showNotification(message, type = 'success') {
            const colors = {
                success: 'border-green-500/50 bg-green-500/10 text-green-400',
                error: 'border-red-500/50 bg-red-500/10 text-red-400'
            };
            
            const el = document.createElement('div');
            el.style.cssText = 'position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 999; backdrop-filter: blur(20px); background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 10px 20px; transition: all 0.5s ease; font-size: 14px;';
            el.className = colors[type];
            el.textContent = message;
            document.body.appendChild(el);
            
            setTimeout(() => {
                el.style.opacity = '0';
                el.style.transform = 'translateX(-50%) translateY(-20px)';
                setTimeout(() => el.remove(), 500);
            }, 2500);
        }
    }
}
</script>
@endpush
@endsection