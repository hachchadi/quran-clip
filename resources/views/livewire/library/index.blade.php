<div x-data="{ 
    player: null,
    isPlaying: false,
    playVideo(url) {
        this.isPlaying = true;
        this.$nextTick(() => {
            const videoElement = this.$refs.videoPlayer;
            
            if (!this.player) {
                this.player = new Plyr(videoElement, {
                    settings: ['quality', 'speed'],
                    invertTime: false,
                    hideControls: false,
                    ratio: null
                });
            }

            this.player.source = {
                type: 'video',
                sources: [{ src: url, type: 'video/mp4' }]
            };

            const handleMetadata = () => {
                const ratio = videoElement.videoWidth / videoElement.videoHeight;
                const modal = this.$refs.modalContainer;
                if (ratio < 1) {
                    modal.style.width = `calc(88vh * ${ratio})`;
                    modal.style.maxWidth = '95vw';
                } else {
                    modal.style.width = 'min(95vw, 1100px)';
                    modal.style.maxWidth = '';
                }
                this.player.play();
            };

            videoElement.addEventListener('loadedmetadata', handleMetadata, { once: true });
            if (videoElement.readyState >= 1) handleMetadata();

            this.player.play();
        });
    },
    closePlayer() {
        if (this.player) this.player.pause();
        this.isPlaying = false;
    }
}">
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 dark:text-white font-quran">
            {{ __('My Library') }}
        </h2>
    </x-slot>

    <div class="py-12 space-y-12 animate-fade-in">
        <!-- Header Quote/Welcome -->
        <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-brand-600 to-emerald-700 p-12 text-white shadow-2xl shadow-brand-500/20">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h1 class="text-4xl font-bold font-quran mb-4">مكتبتك القرآنية الكاملة</h1>
                <p class="text-brand-100 text-lg max-w-2xl italic">"خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ" - تجد هنا كل إنتاجاتك بجودة احترافية.</p>
            </div>
        </div>

        <!-- My Videos Section -->
        <section>
            <div class="flex items-center justify-between mb-8 px-4">
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-3 font-quran">
                    <span class="w-10 h-10 flex items-center justify-center bg-white dark:bg-slate-800 rounded-2xl shadow-sm text-xl border border-slate-100 dark:border-slate-700">📽️</span>
                    جميع الإنتاجات
                </h3>
                <div class="text-sm font-medium text-slate-500 bg-slate-100 dark:bg-slate-800 px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700">{{ $videos->total() }} فيديو</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($videos as $video)
                    <div class="group glass rounded-[2.5rem] overflow-hidden border-slate-100 dark:border-slate-800 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 hover:-translate-y-2">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="{{ $video->background->thumbnail }}" alt="Thumbnail" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-40 group-hover:opacity-70 transition-opacity"></div>
                            
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 backdrop-blur-[4px]">
                                @if($video->status === \App\Enums\VideoStatus::COMPLETED)
                                    <div class="flex flex-col items-center gap-4">
                                        <button @click="playVideo('{{ Storage::url($video->path) }}')" class="w-16 h-16 bg-white text-brand-600 rounded-full flex items-center justify-center shadow-2xl transition-all scale-75 group-hover:scale-100 hover:bg-brand-50">
                                            <svg class="w-8 h-8 fill-current translate-x-1" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path></svg>
                                        </button>
                                    </div>
                                @endif
                            </div>

                            <div class="absolute top-6 right-6">
                                @if($video->status === \App\Enums\VideoStatus::COMPLETED)
                                    <div class="px-3 py-1 bg-emerald-500/90 text-white text-[10px] font-bold rounded-xl backdrop-blur-md shadow-lg">مكتمل</div>
                                @elseif($video->status === \App\Enums\VideoStatus::PROCESSING)
                                    <div class="px-3 py-1 bg-amber-500/90 text-white text-[10px] font-bold rounded-xl backdrop-blur-md shadow-lg animate-pulse flex items-center gap-2">
                                        <svg class="animate-spin h-3 w-3" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        قيد التجهيز
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-8">
                            <div class="flex justify-between items-start mb-6">
                                <div class="space-y-1">
                                    <h4 class="font-bold text-slate-900 dark:text-white font-quran text-2xl group-hover:text-brand-600 transition-colors">{{ $video->surah->name_ar }}</h4>
                                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                        <p class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            {{ $video->created_at->translatedFormat('j F Y') }}
                                        </p>
                                        <div class="w-1 h-1 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
                                        <p class="font-bold text-brand-600 dark:text-brand-400">{{ $video->reciter_name }}</p>
                                        <div class="w-1 h-1 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
                                        <span class="bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded text-[10px] font-bold">الآيات: {{ $video->start_ayah }} - {{ $video->end_ayah }}</span>
                                    </div>

                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                @if($video->status === \App\Enums\VideoStatus::COMPLETED)
                                    <a href="{{ Storage::url($video->path) }}" download class="flex-1 h-14 inline-flex items-center justify-center px-6 bg-brand-600 text-white text-sm font-bold rounded-2xl hover:bg-brand-700 transition-all gap-3 shadow-lg shadow-brand-500/20 active:scale-95">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        تحميل الفيديو
                                    </a>
                                @endif
                                <button type="button" 
                                        wire:click="deleteVideo({{ $video->id }})" 
                                        wire:confirm="هل أنت متأكد من حذف هذا الفيديو نهائياً؟"
                                        class="w-12 h-12 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl border border-slate-100 dark:border-slate-800 transition-all shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center glass rounded-[3rem]">
                        <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-400">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-2">مكتبتك فارغة</h4>
                        <p class="text-slate-500 max-w-xs mx-auto text-sm">ابدأ بإنتاج أول فيديوهاتك الآن لنشر كلمات الله بجودة احترافية.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $videos->links(data: ['scrollTo' => false]) }}
            </div>
        </section>
    <!-- Video Playback Modal -->
    <div x-show="isPlaying" 
         class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-950/98 backdrop-blur-3xl"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak
         style="margin-top: 0;">
        <div x-ref="modalContainer" class="relative w-auto h-auto bg-black rounded-2xl lg:rounded-[3rem] shadow-[0_0_100px_rgba(0,0,0,0.5)] border border-white/10 overflow-hidden video-modal-player" @click.away="closePlayer()">
            <!-- Close Button -->
            <button @click="closePlayer()" class="absolute top-4 right-4 z-[120] w-10 h-10 lg:w-12 lg:h-12 bg-black/40 hover:bg-white/20 text-white rounded-full flex items-center justify-center transition-all backdrop-blur-md border border-white/10 group">
                <svg class="w-5 h-5 lg:w-6 lg:h-6 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="bg-black">
                <video x-ref="videoPlayer" playsinline controls class="w-full h-auto block mx-auto shadow-2xl"></video>
            </div>
        </div>
    </div>
</div>
