<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuranClip - أنشئ فيديو قرآني احترافي</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran:wght@400&family=Readex+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Plyr Player -->
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .landing-player .plyr {
            height: 100%;
            max-height: 88vh;
            background: transparent !important;
        }
        .landing-player .plyr__video-wrapper {
            height: 100% !important;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent !important;
        }
        .landing-player video {
            max-height: 88vh;
            width: auto !important;
            margin: 0 auto;
        }
    </style>
</head>
<body class="antialiased font-sans selection:bg-brand-100 selection:text-brand-900">
    <div class="relative min-h-screen overflow-hidden">
        <!-- Background Orbs -->
        <div class="absolute top-0 -left-4 w-72 h-72 bg-brand-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float" style="animation-delay: 1.5s"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-teal-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float" style="animation-delay: 3s"></div>

        <!-- Navigation -->
        <header class="fixed top-0 left-0 right-0 z-50 py-4 px-4 sm:px-6 lg:px-8 transition-all duration-300 glass border-b-0 m-4 rounded-2xl max-w-7xl mx-auto backdrop-blur-lg">
            <nav class="flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <span class="text-3xl font-bold font-quran text-brand-600 dark:text-brand-400 drop-shadow-sm">
                        QuranClip
                    </span>
                </a>
                <div class="flex items-center gap-6">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-brand-600 dark:text-slate-300 dark:hover:text-brand-400 transition-colors">لوحة التحكم</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-brand-600 dark:text-slate-300 dark:hover:text-brand-400 transition-colors">تسجيل الدخول</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-premium py-2 px-6 text-sm shadow-none">ابدأ مجانًا</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <main class="relative pt-44 pb-20 text-center animate-fade-in">
            <div class="max-w-4xl mx-auto px-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 border border-brand-100 dark:bg-brand-900/30 dark:border-brand-800 text-brand-700 dark:text-brand-300 text-xs font-semibold mb-8 animate-slide-up">
                    <span class="flex h-2 w-2 rounded-full bg-brand-500 animate-pulse"></span>
                    جديد: قوالب سينمائية مميزة متوفرة الآن
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold font-quran leading-tight tracking-tight text-slate-900 dark:text-white animate-slide-up" style="animation-delay: 0.1s">
                    أنشئ فيديو قرآني <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-emerald-600 dark:from-brand-400 dark:to-emerald-400">احترافي في ثماني ثوانٍ</span>
                </h1>
                
                <p class="mt-8 text-xl leading-relaxed text-slate-600 dark:text-slate-400 max-w-2xl mx-auto animate-slide-up" style="animation-delay: 0.2s">
                    حوّل آيات القرآن الكريم إلى مقاطع فيديو سينمائية بجودة عالية وشاركها كصدقة جارية مع العالم، عبر رحلة إبداعية مبسطة.
                </p>
                
                <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4 animate-slide-up" style="animation-delay: 0.3s">
                    <a href="{{ route('register') }}" class="btn-premium group">
                        ابدأ رحلة الإبداع 
                        <svg class="mr-2 w-5 h-5 transition-transform group-hover:-translate-x-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#preview" class="px-8 py-3.5 text-slate-600 dark:text-slate-300 hover:text-brand-600 font-semibold transition-colors">مشاهدة النماذج</a>
                </div>
                
                <div class="mt-8 flex items-center justify-center gap-6 text-sm text-slate-500 animate-slide-up" style="animation-delay: 0.4s">
                    <div class="flex items-center gap-1">
                        <svg class="w-5 h-5 text-brand-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        بدون علامة مائية
                    </div>
                    <div class="flex items-center gap-1">
                        <svg class="w-5 h-5 text-brand-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        جودة 4K
                    </div>
                </div>
            </div>
        </main>

        <!-- Features Section -->
        <section class="py-24 bg-white/50 dark:bg-slate-900/50 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="p-8 rounded-3xl glass hover:border-brand-500/50 transition-all duration-500 group">
                        <div class="w-14 h-14 bg-brand-100 dark:bg-brand-900/50 rounded-2xl flex items-center justify-center mb-6 text-brand-600 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">اختر السورة والآيات</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">قاعدة بيانات كاملة بجميع السور والآيات، مع دعم للنصوص التشكيلية بجودة طباعية فاخرة.</p>
                    </div>
                    
                    <div class="p-8 rounded-3xl glass hover:border-brand-500/50 transition-all duration-500 group">
                        <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/50 rounded-2xl flex items-center justify-center mb-6 text-emerald-600 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a1 1 0 011.414 0L12 14l4.586-4.586a1 1 0 011.414 0L20 16m-7-4v-7m-4 4l4-4 4 4"/></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">خلفيات سينمائية</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">أكثر من 200 خلفية فيديو من الطبيعة والفضاء لتعزيز خشوع المشاهد وتأثير الفيديو.</p>
                    </div>
                    
                    <div class="p-8 rounded-3xl glass hover:border-brand-500/50 transition-all duration-500 group">
                        <div class="w-14 h-14 bg-amber-100 dark:bg-amber-900/50 rounded-2xl flex items-center justify-center mb-6 text-amber-600 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">توليد فوري</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">يعالج نظامنا السحابي فيديوهاتك في ثوانٍ معدودة، دون الحاجة لعتاد قوي في جهازك.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Preview Section -->
        <section id="preview" class="py-24 relative overflow-hidden" 
            x-data="{ 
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
                                // Vertical: Use explicit width calculated from height to ensure perfect fit on desktop
                                modal.style.width = `calc(88vh * ${ratio})`;
                                modal.style.maxWidth = '95vw';
                            } else {
                                // Horizontal: Standard widescreen limits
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
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold font-quran mb-4">مكتبة الإلهام</h2>
                    <p class="text-slate-600 dark:text-slate-400">فيديوهات حقيقية تم إنشاؤها عبر منصتنا وشاركها المبدعون.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($featuredVideos ?? [] as $video)
                        <div class="group glass rounded-[2.5rem] overflow-hidden border-slate-100 dark:border-slate-800 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 hover:-translate-y-2">
                            <div class="relative aspect-video overflow-hidden">
                                <img src="{{ $video->background?->thumbnail }}" alt="Thumbnail" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-40 group-hover:opacity-70 transition-opacity"></div>
                                
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 backdrop-blur-[4px]">
                                    <button @click="playVideo('{{ Storage::url($video->path) }}')" class="w-16 h-16 bg-white text-brand-600 rounded-full flex items-center justify-center shadow-2xl transition-all scale-75 group-hover:scale-100 hover:bg-brand-50">
                                        <svg class="w-8 h-8 fill-current translate-x-1" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path></svg>
                                    </button>
                                </div>

                                <div class="absolute top-6 right-6">
                                    <div class="px-3 py-1 bg-brand-500/90 text-white text-[10px] font-bold rounded-xl backdrop-blur-md shadow-lg">نموذج حي</div>
                                </div>
                            </div>

                            <div class="p-8">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="text-xs font-bold text-brand-600 dark:text-brand-400 bg-brand-50 dark:bg-brand-900/30 px-3 py-1 rounded-full uppercase tracking-wider">
                                        {{ $video->surah?->name_ar ?? 'سورة' }}
                                    </div>
                                    <div class="text-[10px] font-medium text-slate-400">
                                        {{ $video->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-2 font-quran leading-tight">
                                    {{ $video->surah?->name_ar }} ({{ $video->start_ayah }}-{{ $video->end_ayah }})
                                </h4>
                                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                                    تم إنتاجه بخلفية "{{ $video->background?->name_ar }}" وبصوت القارئ {{ $video->reciter_name }}.
                                </p>
                            </div>
                        </div>
                    @empty
                        <!-- Fallback Static Examples if No Videos Yet -->
                        @foreach([
                            ['title' => 'سورة الإخلاص', 'desc' => 'تأملات في الفضاء', 'img' => 'https://images.pexels.com/photos/1252890/pexels-photo-1252890.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1'],
                            ['title' => 'سورة الفاتحة', 'desc' => 'طبيعة غابات الأمازون', 'img' => 'https://images.pexels.com/photos/1757363/pexels-photo-1757363.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1'],
                            ['title' => 'سورة النبأ', 'desc' => 'غيوم الغروب الساحرة', 'img' => 'https://images.pexels.com/photos/8637245/pexels-photo-8637245.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1'],
                        ] as $item)
                        <div class="group relative rounded-3xl overflow-hidden glass hover:scale-[1.02] transition-all duration-500 shadow-xl">
                            <img src="{{ $item['img'] }}" class="w-full h-80 object-cover grayscale-[0.3] group-hover:grayscale-0 transition-all">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60"></div>
                            <div class="absolute bottom-6 right-6 left-6 text-white text-right">
                                <h3 class="text-xl font-bold font-quran mb-1">{{ $item['title'] }}</h3>
                                <p class="text-sm text-slate-300">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    @endforelse
                </div>
            </div>

            <!-- Video Playback Modal -->
            <div x-show="isPlaying" 
                 class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-slate-950/98 backdrop-blur-3xl"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 x-cloak>
                <div x-ref="modalContainer" class="relative w-auto h-auto bg-black rounded-2xl lg:rounded-[3rem] shadow-[0_0_100px_rgba(0,0,0,0.5)] border border-white/10 overflow-hidden landing-player" @click.away="closePlayer()">
                    <!-- Close Button -->
                    <button @click="closePlayer()" class="absolute top-4 right-4 z-[1010] w-10 h-10 lg:w-12 lg:h-12 bg-black/40 hover:bg-white/20 text-white rounded-full flex items-center justify-center transition-all backdrop-blur-md border border-white/10 group">
                        <svg class="w-5 h-5 lg:w-6 lg:h-6 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <div class="bg-black">
                        <video x-ref="videoPlayer" playsinline controls class="w-full h-auto block mx-auto shadow-2xl"></video>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24 px-4">
            <div class="max-w-5xl mx-auto glass rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden border-2 border-brand-500/20">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-600/10 via-transparent to-emerald-600/10"></div>
                <div class="relative z-10">
                    <h2 class="text-4xl md:text-5xl font-bold font-quran mb-8">هل أنت مستعد لنشر الخير؟</h2>
                    <p class="text-xl text-slate-600 dark:text-slate-400 mb-10 max-w-2xl mx-auto leading-relaxed">انضم لأكثر من 10,000 مستخدم حوّلوا آيات الله إلى محتوى بصري ملهم.</p>
                    <a href="{{ route('register') }}" class="btn-premium px-12 py-5 text-xl">
                        ابدأ الآن مجانًا
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-12 border-t border-slate-200 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-8 text-slate-500">
                <div class="flex flex-col items-center md:items-start gap-4">
                    <span class="text-2xl font-bold font-quran text-brand-600">QuranClip</span>
                    <p class="text-sm">نحن نؤمن بقوة المحتوى القرآني في تغيير العالم للأفضل.</p>
                </div>
                <div class="flex gap-8 text-sm font-semibold">
                    <a href="#" class="hover:text-brand-600 transition-colors">عن المنصة</a>
                    <a href="#" class="hover:text-brand-600 transition-colors">التواصل</a>
                    <a href="#" class="hover:text-brand-600 transition-colors">السياسات</a>
                </div>
                <p class="text-xs">&copy; {{ date('Y') }} QuranClip. جميع الحقوق محفوظة.</p>
            </div>
        </footer>
    </div>
    <!-- Plyr Player Script -->
    <script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
</body>
</html>