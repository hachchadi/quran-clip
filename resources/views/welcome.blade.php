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
        <section id="preview" class="py-24 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold font-quran mb-4">مكتبة الإلهام</h2>
                    <p class="text-slate-600 dark:text-slate-400">فيديوهات تم إنشاؤها عبر منصتنا وشاركتها القلوب.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach([
                        ['title' => 'سورة الإخلاص', 'desc' => 'تأملات في الفضاء', 'img' => 'https://images.pexels.com/photos/1252890/pexels-photo-1252890.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1'],
                        ['title' => 'سورة الفاتحة', 'desc' => 'طبيعة غابات الأمازون', 'img' => 'https://images.pexels.com/photos/1757363/pexels-photo-1757363.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1'],
                        ['title' => 'سورة النبأ', 'desc' => 'غيوم الغروب الساحرة', 'img' => 'https://images.pexels.com/photos/8637245/pexels-photo-8637245.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1'],
                    ] as $item)
                    <div class="group relative rounded-3xl overflow-hidden glass hover:scale-[1.02] transition-all duration-500 shadow-xl">
                        <img src="{{ $item['img'] }}" class="w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60"></div>
                        <div class="absolute bottom-6 right-6 left-6 text-white text-right">
                            <h3 class="text-xl font-bold font-quran mb-1">{{ $item['title'] }}</h3>
                            <p class="text-sm text-slate-300">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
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
</body>
</html>