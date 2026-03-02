<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'معرض تصاميم غايتك')</title>
    @vite(['resources/css/app.css'])
    <style>
        /* تخصيص مسطرة التمرير للقوائم الفرعية */
        .overflow-y-auto::-webkit-scrollbar {
            width: 4px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: transparent;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #1a4d43;
            border-radius: 10px;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .submenu::-webkit-scrollbar {
            width: 4px;
        }

        .submenu::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 10px;
        }
    </style>
    @stack('style')

</head>

<body class="bg-gray-50 font-sans min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-[#1a4d43] text-white h-16 sticky top-0 z-50 border-b border-white/10 backdrop-blur-md">
        <div class="container mx-auto px-6 h-full flex items-center justify-between relative">


            <button id="hamburgerBtn" class="text-white/60 hover:text-white transition-colors p-2 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7">
                    </path>
                </svg> </button>

            <div class="flex-1 max-w-xl mx-4 md:mx-10 {{ Request::is('/') ? 'hidden lg:invisible' : '' }}">
                <form action="{{ route('search') }}" method="GET"
                    class="relative flex items-center bg-white/5 rounded-xl border border-white/10 focus-within:bg-white/10 transition-all">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="ابحث هنا..."
                        class="w-full h-10 pr-4 pl-12 bg-transparent text-white placeholder-white/30 outline-none text-sm">

                    <button type="submit"
                        class="absolute left-1 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/20 text-white w-8 h-8 rounded-lg flex items-center justify-center transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>

            <div class="flex items-center">
                <a href="/" class="flex flex-col text-right group">
                    <span
                        class="font-bold text-lg tracking-tight text-white/80 group-hover:text-white transition-all duration-300">
                        GhayaTech
                    </span>
                    <span
                        class="text-[8px] uppercase tracking-[0.2em] text-white/40 group-hover:text-white/70 transition-all">
                        Design Studio
                    </span>
                </a>
            </div>

            <!-- Dropdown Menu (Hidden by Default) -->
            <div id="dropdownMenu"
                class="absolute right-4 top-full mt-3 w-72 md:w-80 bg-white text-[#2f6b5b] shadow-2xl rounded-2xl border border-gray-100 hidden z-50 overflow-visible">

                <ul class="py-3">
                    <li>
                        <a href="{{ route('home') }}"
                            class="flex items-center px-5 py-2.5 mx-2 rounded-xl hover:bg-[#f0f7f5] transition-colors font-medium">
                            <span class="w-2 h-2 bg-[#1a4d43] rounded-full ml-3"></span>
                            الرئيسية
                        </a>
                    </li>

                    <hr class="my-2 border-gray-50 mx-5">

                    @foreach ($mainCategories as $category)
                        <li class="relative group px-2">
                            <div class="flex items-center justify-between">
                                <a href="{{ route('category.show', $category->slug) }}"
                                    class="flex-grow flex justify-between items-center px-4 py-3 rounded-xl hover:bg-[#f0f7f5] transition-all duration-300">
                                    <span class="font-medium tracking-wide">{{ $category->name }}</span>
                                    <span
                                        class="text-[10px] font-bold bg-[#1a4d43]/10 text-[#1a4d43] rounded-lg px-2 py-0.5 ml-2">
                                        {{ $category->designs_count }}
                                    </span>
                                </a>

                                <button class="submenu-toggle md:hidden p-3 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-4 w-4 transition-transform duration-200" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>

                            {{-- القائمة الفرعية: تمت إضافة جسر invisible وتعديل السكرول --}}
                            <ul
                                class="submenu
                           /* موبايل */
                           hidden bg-white border-r-2 border-gray-100 mx-2 my-1
                           /* لابتوب */
                           md:absolute md:right-[100%] md:top-0 md:w-[600px]
                           md:bg-white md:shadow-2xl md:border md:border-gray-100 md:rounded-2xl
                           md:p-4 md:grid-cols-3 md:gap-2
                           /* الجسر: يمنع اختفاء القائمة عند حركة الماوس السريعة */
                           md:pr-[15px] md:mr-[-5px]
                           /* السكرول */
                           max-h-[60vh] overflow-y-auto
                           md:hidden md:group-hover:grid md:z-[100]">

                                @foreach ($category->children as $child)
                                    <li>
                                        <a href="{{ route('category.show', $child->slug) }}"
                                            class="flex justify-between items-center px-3 py-2 hover:bg-[#f0f7f5] text-sm text-gray-600 rounded-lg">
                                            <span class="truncate ml-1">{{ $child->name }}</span>
                                            <span
                                                class="text-[8px] bg-gray-50 px-1 rounded border border-gray-100 uppercase tracking-tighter shrink-0">
                                                {{ $child->designs_count }}
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#1a4d43] text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>© 2026 GhayaTech. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script>
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const dropdownMenu = document.getElementById('dropdownMenu');

        hamburgerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdownMenu.classList.toggle('hidden');
        });

        document.querySelectorAll('.submenu-toggle').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const submenu = button.closest('li').querySelector('.submenu');
                const arrow = button.querySelector('svg');

                // إغلاق أي قائمة فرعية أخرى مفتوحة لتسهيل التصفح
                document.querySelectorAll('.submenu').forEach(s => {
                    if (s !== submenu && window.innerWidth < 768) s.classList.add('hidden');
                });

                submenu.classList.toggle('hidden');
                arrow.classList.toggle('rotate-180');
            });
        });

        // حل مشكلة سكرول الجوال:
        // عندما يلمس المستخدم القائمة الفرعية، نمنع سكرول الصفحة الخلفية
        const submenus = document.querySelectorAll('.submenu');
        submenus.forEach(menu => {
            menu.addEventListener('touchstart', () => {
                if (window.innerWidth < 768) {
                    document.body.style.overflow = 'hidden';
                }
            }, {
                passive: true
            });

            menu.addEventListener('touchend', () => {
                if (window.innerWidth < 768) {
                    document.body.style.overflow = '';
                }
            }, {
                passive: true
            });
        });

        document.addEventListener('click', (e) => {
            if (!dropdownMenu.contains(e.target) && !hamburgerBtn.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    </script>

    @stack('script')
</body>

</html>
