<div x-data="{ 
    isProcessing: false, 
    progress: 0, 
    statusText: 'جاري البدء...',
    videoId: null,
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
                    ratio: null // Let it be automatic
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
                    // Vertical: Use explicit width calculated from height for perfect desktop fit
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
            
            // Fallback if metadata already loaded or event missed
            if (videoElement.readyState >= 1) handleMetadata();
            
            this.player.play();
        });
    },
    closePlayer() {
        if (this.player) this.player.pause();
        this.isPlaying = false;
    }
}" 
x-on:start-encoding.window="
    isProcessing = true;
    progress = 0;
    statusText = 'جاري تهيئة المحرك...';
"
x-on:ffmpeg-status-update.window="statusText = $event.detail.text; progress = $event.detail.prog ?? progress"
x-on:ffmpeg-progress-update.window="progress = $event.detail.progress"
x-on:encoding-finished.window="isProcessing = false; progress = 0;"
class="space-y-10 py-8 animate-fade-in">

    <!-- FFmpeg Progress Overlay -->
    <template x-if="isProcessing">
        <div class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/80 backdrop-blur-md" style="margin-top:0; animation-delay: 0.1s">
            <div class="bg-white dark:bg-slate-800 p-10 rounded-[2.5rem] shadow-2xl max-w-md w-full mx-4 border border-white/20 animate-fade-in">
                <div class="text-center space-y-6">
                    <div class="relative w-32 h-32 mx-auto">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-slate-200 dark:text-slate-700" stroke-width="8" stroke="currentColor" fill="transparent" r="58" cx="64" cy="64"/>
                            <circle class="text-brand-600 transition-all duration-300" stroke-width="8" :stroke-dasharray="364.4" :stroke-dashoffset="364.4 - (364.4 * progress / 100)" stroke-linecap="round" stroke="currentColor" fill="transparent" r="58" cx="64" cy="64"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl font-bold font-mono text-slate-900 dark:text-white" x-text="progress + '%'"></span>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-slate-900 dark:text-white" x-text="statusText"> جاري معالجة الفيديو... </h4>
                        <p class="text-slate-400 text-sm mt-2">يرجى إبقاء هذه النافذة مفتوحة لضمان اكتمال عملية الإنتاج بنجاح.</p>
                    </div>
                </div>
            </div>
        </div>
    </template>
    <!-- Header Quote/Welcome -->
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-600 to-emerald-700 p-8 md:p-12 text-white shadow-2xl shadow-brand-500/20">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="text-center md:text-right">
                <h2 class="text-3xl md:text-4xl font-bold font-quran mb-4">أهلاً بك، {{ auth()->user()->name }}</h2>
                <p class="text-brand-100 text-lg max-w-xl italic">"فَذَكِّرْ بِالْقُرْآنِ مَن يَخَافُ وَعِيدِ"</p>
            </div>
            <div class="flex gap-4">
                <div class="glass border-white/20 px-6 py-4 rounded-2xl text-center min-w-[120px]">
                    <span class="block text-3xl font-bold mb-1">{{ auth()->user()->videos()->count() }}</span>
                    <span class="text-xs text-brand-100 uppercase tracking-wider">فيديو</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Generator -->
    <section class="animate-slide-up" style="animation-delay: 0.1s">
        <div class="glass rounded-[2.5rem] overflow-hidden border-brand-500/10">
            <div class="p-8 md:p-12">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-brand-100 dark:bg-brand-900/50 rounded-2xl flex items-center justify-center text-brand-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white">توليد فيديو جديد</h3>
                        <p class="text-sm text-slate-500">اختر السورة والمشاهد السينمائية لإنشاء محتوى قرآني احترافي.</p>
                    </div>
                </div>

                @if (session('status'))
                <div class="mb-8 p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/30 rounded-2xl flex items-center gap-3 animate-fade-in">
                    <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 dark:text-emerald-300">{{ session('status') }}</p>
                </div>
                @endif

                <form wire:submit.prevent="generateVideo" class="space-y-12">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Step 1: Surah -->
                        <div class="space-y-6">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">١</span>
                                اختر السورة الكريمة
                            </label>
                            <div class="relative group">
                                <select wire:model.live="surah_id" id="surah_id" class="w-full h-16 pr-12 rounded-2xl border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all cursor-pointer font-quran text-xl appearance-none shadow-sm">
                                    <option value="">اختار السورة...</option>
                                    @foreach($surahs as $surah)
                                    <option value="{{ $surah->id }}">{{ $surah->name_ar }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-brand-600 h-6 w-6 pointer-events-none">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.246.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('surah_id')" />
                        </div>

                        <!-- Step 2: Reciter -->
                        <div class="space-y-6">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">٢</span>
                                اختر القارئ
                            </label>
                            <div class="relative group">
                                <select wire:model.live="reciter_id" id="reciter_id" class="w-full h-16 pr-12 rounded-2xl border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all cursor-pointer font-bold text-slate-700 dark:text-slate-200 appearance-none shadow-sm">
                                    @foreach($reciters as $reciter)
                                    <option value="{{ $reciter['id'] }}">{{ $reciter['name'] }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-brand-600 h-6 w-6 pointer-events-none">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                    </svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('reciter_id')" />
                        </div>

                        <!-- Step 3: Ayah Range -->
                        <div class="space-y-6">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">٣</span>
                                اختيار الآيات
                            </label>
                            <div class="flex gap-4">
                                <div class="flex-1 space-y-2">
                                    <span class="text-[10px] uppercase font-bold text-slate-400 mr-2">من الآية</span>
                                    <select wire:model.live="start_ayah" class="w-full h-12 rounded-xl border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all shadow-sm font-bold">
                                        @for($i = 1; $i <= $max_ayahs; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                    </select>
                                </div>
                                <div class="flex-1 space-y-2">
                                    <span class="text-[10px] uppercase font-bold text-slate-400 mr-2">إلى الآية</span>
                                    <select wire:model.live="end_ayah" class="w-full h-12 rounded-xl border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all shadow-sm font-bold">
                                        @for($i = $start_ayah; $i <= $max_ayahs; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                    </select>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('start_ayah')" />
                            <x-input-error :messages="$errors->get('end_ayah')" />
                        </div>

                        <!-- Step 4: Aspect Ratio -->
                        <div class="col-span-full space-y-6 pt-4">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">٤</span>
                                اختر مقاس الفيديو (المنصة المستهدفة)
                            </label>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @php
                                    $ratios = [
                                        ['id' => '9:16', 'name' => 'TikTok / Reels', 'icon' => '📱', 'desc' => 'عمودي 9:16'],
                                        ['id' => '16:9', 'name' => 'YouTube / TV', 'icon' => '📺', 'desc' => 'عرضي 16:9'],
                                        ['id' => '1:1', 'name' => 'Instagram / FB', 'icon' => '🟩', 'desc' => 'مربع 1:1'],
                                        ['id' => '4:5', 'name' => 'Portrait Feed', 'icon' => '👤', 'desc' => 'بورتريه 4:5'],
                                    ];
                                @endphp
                                
                                @foreach($ratios as $ratio)
                                <label class="relative group cursor-pointer">
                                    <input type="radio" wire:model.live="aspect_ratio" value="{{ $ratio['id'] }}" class="sr-only">
                                    <div class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all duration-300 {{ $aspect_ratio == $ratio['id'] ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-950/20 ring-4 ring-brand-500/10' : 'border-slate-100 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 hover:border-brand-200' }}">
                                        <span class="text-3xl mb-2">{{ $ratio['icon'] }}</span>
                                        <span class="text-xs font-bold text-slate-900 dark:text-white">{{ $ratio['name'] }}</span>
                                        <span class="text-[10px] text-slate-500 mt-1">{{ $ratio['desc'] }}</span>
                                    </div>
                                    @if($aspect_ratio == $ratio['id'])
                                    <div class="absolute -top-2 -right-2 bg-brand-500 text-white rounded-full p-1 shadow-lg">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" />
                                        </svg>
                                    </div>
                                    @endif
                                </label>
                        @endforeach
                            </div>
                        </div>

                        <!-- Step 5: Arabic Font -->
                        <div class="col-span-full space-y-6 pt-4">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">٥</span>
                                اختر الخط العربي
                            </label>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach($fonts as $f)
                                <label class="relative group cursor-pointer">
                                    <input type="radio" wire:model.live="font_id" value="{{ $f->id }}" class="sr-only">
                                    <div class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all duration-300 {{ $font_id == $f->id ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-950/20 ring-4 ring-brand-500/10' : 'border-slate-100 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 hover:border-brand-200' }}">
                                        <span class="text-lg font-bold mb-1" style="font-family: '{{ $f->font_handle }}', sans-serif;">{{ $f->name }}</span>
                                    </div>
                                    @if($font_id == $f->id)
                                    <div class="absolute -top-2 -right-2 bg-brand-500 text-white rounded-full p-1 shadow-lg">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" />
                                        </svg>
                                    </div>
                                    @endif
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Step 6: Ambient Sound -->
                        <div class="col-span-full space-y-6 pt-4">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">٦</span>
                                صوت المحيط (اختياري)
                            </label>
                            
                            <div class="grid grid-cols-3 gap-4">
                                @foreach($ambientSounds as $s)
                                <label class="relative group cursor-pointer">
                                    <input type="radio" wire:model.live="ambient_id" value="{{ $s->id }}" class="sr-only">
                                    <div class="flex flex-col items-center p-3 rounded-2xl border-2 transition-all duration-300 {{ $ambient_id == $s->id ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-950/20 ring-4 ring-brand-500/10' : 'border-slate-100 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 hover:border-brand-200' }}">
                                        <span class="text-xl mb-1">{{ $s->icon }}</span>
                                        <span class="text-[11px] font-bold">{{ $s->name }}</span>
                                    </div>
                                    @if($ambient_id == $s->id)
                                    <div class="absolute -top-2 -right-2 bg-brand-500 text-white rounded-full p-1 shadow-lg">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" />
                                        </svg>
                                    </div>
                                    @endif
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Step 7: Translation -->
                        <div class="col-span-full space-y-6 pt-4">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">٧</span>
                                الترجمة (الإنجليزية)
                            </label>
                            
                            <div class="flex items-center p-4 rounded-2xl border-2 border-slate-100 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 transition-all hover:bg-white dark:hover:bg-slate-900 shadow-sm">
                                <label class="relative inline-flex items-center cursor-pointer w-full justify-between">
                                    <span class="text-sm font-bold text-slate-900 dark:text-slate-300">إظهار الترجمة الإنجليزية أسفل الآية</span>
                                    <input type="checkbox" wire:model.live="show_translation" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 dark:peer-focus:ring-brand-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[calc(100%-20px-2px)] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-brand-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Step 8: Background -->
                    <div class="space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-300">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs text-white">٨</span>
                                اختر المشهد الخلفي
                            </label>


                            <div class="relative w-full sm:w-72 group">
                                <input wire:model.live.debounce.300ms="search" type="text" placeholder="ابحث عن مشهد..." class="w-full h-11 pr-10 pl-4 rounded-xl border-slate-200 dark:border-slate-700 bg-white/50 dark:bg-slate-800/50 focus:border-brand-500 focus:ring-brand-500 text-sm transition-all shadow-sm">
                                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-brand-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="relative">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 gap-4 p-4 rounded-[2rem] bg-slate-50/50 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-800/50 transition-all">
                                @forelse($backgrounds as $background)
                                <label class="relative group cursor-pointer" wire:key="background-{{ $background->id }}">
                                    <input type="radio" wire:model.live="background_id" value="{{$background->id}}" class="sr-only">
                                    <div class="relative rounded-2xl overflow-hidden aspect-[4/3] border-4 transition-all duration-300 {{ $background_id == $background->id ? 'border-brand-500 ring-8 ring-brand-500/10 scale-[0.98]' : 'border-white dark:border-slate-800 shadow-sm' }}">
                                        <img src="{{ $background->thumbnail }}" alt="{{ $background->name_ar }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>

                                        <div class="absolute inset-0 flex flex-col justify-end p-4">
                                            <span class="text-sm text-white font-bold truncate drop-shadow-md">{{ $background->name_ar }}</span>
                                        </div>

                                        @if($background_id == $background->id)
                                        <div class="absolute top-3 left-3 bg-brand-500 text-white rounded-xl p-2 shadow-xl">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" />
                                            </svg>
                                        </div>
                                        @endif
                                    </div>
                                </label>
                                @empty
                                <div class="col-span-full py-12 text-center text-slate-500 text-sm">
                                    لم يتم العثور على نتائج للبحث "{{ $search }}"
                                </div>
                                @endforelse
                            </div>

                            <div class="mt-6">
                                {{ $backgrounds->links(data: ['scrollTo' => false]) }}
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('background_id')" class="mt-2" />
                    </div>

                    <div class="pt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 flex items-center justify-center text-emerald-500 border border-emerald-100 dark:border-emerald-900/30">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h5 class="text-sm font-bold text-slate-800 dark:text-slate-200">جاهز للبدء؟</h5>
                                <p class="text-xs text-slate-500">سيتم معالجة الفيديو بجودة HD 1080p فور النقر.</p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center gap-4 w-full md:w-auto">
                            <button type="button" wire:click="showPreview" wire:loading.attr="disabled"
                                    class="w-full md:w-auto px-8 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold transition-all duration-300 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                معاينة
                            </button>

                            <button type="submit" wire:loading.attr="disabled" class="btn-premium w-full md:w-auto px-12 h-16 rounded-2xl gap-3 text-lg font-bold shadow-2xl shadow-brand-500/30">
                                <span wire:loading.remove class="flex items-center gap-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    إنشاء الفيديو الآن
                                </span>
                                <span wire:loading class="flex items-center gap-3">
                                    <svg class="animate-spin h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    جارٍ معالجة طلبك...
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- My Videos -->
    <section class="animate-slide-up" style="animation-delay: 0.2s">
        <div class="flex items-center justify-between mb-8 px-4">
            <h3 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-3 font-quran">
                <span class="w-10 h-10 flex items-center justify-center bg-white dark:bg-slate-800 rounded-2xl shadow-sm text-xl border border-slate-100 dark:border-slate-700">🎬</span>
                مكتبتك القرآنية
            </h3>
            <div class="flex items-center gap-4">
                <a href="{{ route('library') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700 underline transition-colors" wire:navigate>عرض الكل</a>
                <div class="text-xs font-bold text-slate-400 bg-slate-100 dark:bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700">آخر 3 فيديوهات</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($videos as $video)
            <div class="group glass rounded-[2.5rem] overflow-hidden border-slate-100 dark:border-slate-800 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 hover:-translate-y-2">
                <div class="relative aspect-video overflow-hidden">
                    <img src="{{ $video->background->thumbnail }}" alt="Thumbnail" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">

                    <!-- Premium Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-40 group-hover:opacity-70 transition-opacity"></div>

                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 backdrop-blur-[4px]">
                        @if($video->status === \App\Enums\VideoStatus::COMPLETED)
                        <div class="flex flex-col items-center gap-4">
                            <button @click="playVideo('{{ Storage::url($video->path) }}')" class="w-16 h-16 bg-white text-brand-600 rounded-full flex items-center justify-center shadow-2xl transition-all scale-75 group-hover:scale-100 hover:bg-brand-50">
                                <svg class="w-8 h-8 fill-current translate-x-1" viewBox="0 0 20 20">
                                    <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path>
                                </svg>
                            </button>
                        </div>
                        @endif
                    </div>

                    <!-- Status Badge -->
                    <div class="absolute top-6 right-6">
                        @if($video->status === \App\Enums\VideoStatus::COMPLETED)
                        <div class="px-3 py-1 bg-emerald-500/90 text-white text-[10px] font-bold rounded-xl backdrop-blur-md shadow-lg">مكتمل</div>
                        @elseif($video->status === \App\Enums\VideoStatus::PROCESSING)
                        <div class="px-3 py-1 bg-amber-500/90 text-white text-[10px] font-bold rounded-xl backdrop-blur-md shadow-lg animate-pulse flex items-center gap-2">
                            <svg class="animate-spin h-3 w-3" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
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
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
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
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            تحميل الفيديو
                        </a>
                        @endif
                        <button type="button" 
                                wire:click="deleteVideo({{ $video->id }})" 
                                wire:confirm="هل أنت متأكد من حذف هذا الفيديو نهائياً؟"
                                class="w-12 h-12 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl border border-slate-100 dark:border-slate-800 transition-all shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-24 text-center glass rounded-[3rem]">
                <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-400">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-2">مكتبتك فارغة</h4>
                <p class="text-slate-500 max-w-xs mx-auto text-sm">ابدأ بإنتاج أول فيديوهاتك الآن لنشر كلمات الله بجودة احترافية.</p>
            </div>
            @endforelse
        </div>



    </section>

    <!-- Preview Modal -->
    <div x-data="{ open: false, imgSrc: '' }" 
         x-on:open-preview.window="open = true; imgSrc = $event.detail.img"
         x-show="open" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
         x-cloak>
        <div class="relative max-w-lg w-full bg-white dark:bg-slate-900 rounded-3xl overflow-hidden shadow-2xl" @click.away="open = false">
            <div class="absolute top-4 right-4 z-10">
                <button @click="open = false" class="p-2 bg-slate-900/50 hover:bg-slate-900 text-white rounded-full transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="p-2">
                <img :src="imgSrc" class="w-full h-auto rounded-2xl shadow-inner" alt="Preview">
            </div>
            
            <div class="p-6 text-center">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2 font-quran">معاينة التنسيق</h3>
                <p class="text-sm text-slate-500">هكذا سيظهر النص والخط على الفيديو المختار.</p>
                <button @click="open = false" class="mt-6 w-full py-3 bg-brand-600 hover:bg-brand-700 text-white rounded-2xl font-bold transition-all">
                    موافق، تم
                </button>
            </div>
        </div>
    </div>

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

    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {
                window.addEventListener('start-preview', async (event) => {
                    let data = event.detail;
                    if (Array.isArray(data)) data = data[0];
                    console.log('Generating preview...', data);
                    try {
                        const img = await window.QuranVideoProcessor.generatePreview(data);
                        window.dispatchEvent(new CustomEvent('open-preview', { detail: { img: img } }));
                    } catch (e) {
                        console.error('Preview failed', e);
                        alert('فشل إنشاء المعاينة. يرجى المحاولة مرة أخرى.');
                    }
                });

                window.addEventListener('start-encoding', async (event) => {
                    // Handle different event detail structures (Livewire 2 vs 3 vs Dispatch)
                    let data = event.detail;
                    if (Array.isArray(data)) data = data[0];
                    
                    if (!data) {
                        console.error('No data received for encoding');
                        return;
                    }
                    
                    console.log('Starting Encoding with Processor...', data);
                    
                    try {
                        // Start Processing
                        const videoFile = await window.QuranVideoProcessor.start(data);
                        
                        if (!videoFile) { // Added check for null/undefined videoFile
                            console.error('Video file generation failed or returned null.');
                            alert('فشل إنشاء الفيديو: لم يتم إنشاء ملف الفيديو.');
                            window.dispatchEvent(new CustomEvent('encoding-finished'));
                            return;
                        }
                        if (videoFile.size === 0) {
                            console.error('Generated video is empty!');
                            alert('فشل إنشاء الفيديو: الملف الناتج فارغ.');
                            window.dispatchEvent(new CustomEvent('encoding-finished'));
                            return;
                        }
                        
                        console.log('Starting Upload. File Info:', {
                            name: videoFile.name,
                            type: videoFile.type,
                            size: videoFile.size,
                            lastModified: videoFile.lastModified
                        });

                        window.dispatchEvent(new CustomEvent('ffmpeg-status-update', { detail: { text: 'جاري رفع الفيديو...', prog: 95 } }));

                        @this.upload('videoFile', videoFile, 
                            (uploadedFilename) => {
                                console.log('Upload Complete. Filename:', uploadedFilename);
                                @this.call('saveVideo', data.videoId);
                            }, 
                            (error) => {
                                console.error('Upload failed error object:', error);
                                let errorMsg = 'Unknown error';
                                try {
                                    errorMsg = (error && typeof error === 'object') ? JSON.stringify(error) : String(error);
                                } catch(e) { errorMsg = 'Could not stringify error'; }
                                
                                alert('فشل رفع الفيديو: ' + errorMsg);
                                window.dispatchEvent(new CustomEvent('encoding-finished'));
                            },
                            (event) => {
                                // Upload Progress
                                console.log('Upload Progress:', event.detail.progress);
                            }
                        );

                    } catch (error) {
                        console.error('Processing Failed:', error);
                        alert('حدث خطأ أثناء المعالجة: ' + error.message);
                        window.dispatchEvent(new CustomEvent('encoding-finished'));
                    }
                });
            });
        </script>
    @endpush
</div>