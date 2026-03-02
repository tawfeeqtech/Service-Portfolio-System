@extends('layouts.app')

@push('style')
    <style>
        /* إخفاء السكرول بار للمصغرات */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* تنسيق المصغر النشط */
        .thumb-active {
            border: 2px solid #fff;
            opacity: 1 !important;
        }

        /* إعدادات الخلفية السوداء (اللايت بوكس) */
        #lightbox {
            cursor: zoom-out;
            /* الضغط على السواد يغلق */
        }

        /* حاوية الصورة الرئيسية */
        #main-image-container {
            width: 100%;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            /* يمنع السكرول في الوضع الطبيعي */
            position: relative;
            cursor: zoom-out;
            /* الفراغ المحيط بالصورة يغلق */
        }

        /* الصورة في وضعها الطبيعي */
        #main-lightbox-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            cursor: zoom-in;
            /* الماوس فوق الصورة يوحي بالتكبير */
            transition: transform 0.3s ease-in-out;
            display: block;
        }

        /* --- حالة التكبير الذكي --- */

        /* 1. الحاوية عند التكبير */
        #main-image-container.allow-scroll {
            display: block;
            /* نغيرها لـ block ليتمكن السكرول من العمل بحرية */
            overflow: auto;
            /* تفعيل أشرطة التمرير */
            cursor: default;
        }

        /* 2. الصورة عند التكبير */
        #main-lightbox-img.zoomed {
            max-width: none;
            /* إزالة قيود العرض */
            max-height: none;
            /* إزالة قيود الارتفاع */
            width: 110ch;
            /* نسبة التكبير (يمكنك تعديلها حسب الرغبة) */
            height: auto;
            cursor: zoom-out;
            /* الضغط مرة أخرى يصغر */
            margin: 0 auto;
            /* توسيط الصورة */
        }

        /* تحسين شكل أشرطة التمرير (Scrollbars) عند التكبير */
        #main-image-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        #main-image-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        #main-image-container::-webkit-scrollbar-thumb {
            background: #555;
            border-radius: 10px;
        }

        #main-image-container::-webkit-scrollbar-thumb:hover {
            background: #777;
        }

        /* المصغرات لا تتأثر بماوس الإغلاق */
        #thumbnails-container {
            cursor: default;
        }

        [x-text] {
            transition: all 0.3s ease;
        }

        .count-up {
            animation: bounce 0.5s ease;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.3);
                color: #10b981;
            }

            /* يتضخم ويتحول للأخضر لحظياً */
        }
    </style>
@endpush
@section('title', 'معرض تصاميم غايتك')
@section('content')
    <!-- Sidebar Navigation -->
    {{-- <div id="sideNav" class="fixed inset-0 z-50 bg-black bg-opacity-50 hidden">
        <div class="fixed right-0 top-0 h-full w-4/5 max-w-sm bg-white shadow-lg p-6 transform transition-transform duration-300 translate-x-full"
            id="navPanel">
            <button id="closeBtn" class="absolute left-4 top-4 text-gray-500 text-2xl">&times;</button>
            <ul class="mt-12 space-y-4">
                <li><a href="{{ route('home') }}" class="block py-2 text-[#1a4d43] hover:text-green-700">الرئيسية</a></li>
                @foreach ($allMainCategories as $mainCat)
                    <li>
                        <a href="#"
                            class="block py-2 text-[#1a4d43] hover:text-green-700 flex justify-between items-center">
                            {{ $mainCat->name }}
                            <span class="text-sm">▼</span>
                        </a>
                        @if ($mainCat->children->count())
                            <ul class="pr-4 mt-2 space-y-1">
                                @foreach ($mainCat->children as $child)
                                    <li>
                                        <a href="{{ route('category.show', $child->slug) }}"
                                            class="block py-1 text-gray-600 hover:text-[#1a4d43]">
                                            {{ $child->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div> --}}



    {{-- @if (isset($searchQuery))
        <div class="mt-2 text-gray-500 italic">
            تم العثور على ({{ $designs->total() }}) تصميم يطابق بحثك..
        </div>
    @endif --}}

    <div class="container mx-auto px-4 py-10 flex flex-col md:flex-row gap-8">
        <!-- Sidebar Tree -->
        <!-- Categories -->
        <!-- Categories -->
        <!-- Categories -->
        <aside class="hidden md:block md:w-1/4 bg-white p-6 rounded-xl shadow-sm h-fit">


            <h3 class="font-bold text-lg text-[#1a4d43] mb-6 pb-2 border-b">الأقسام</h3>
            <ul class="space-y-1">
                @foreach ($allMainCategories as $mainCat)
                    @php
                        $currentId = $category?->id;
                        $parentId = $category?->parent_id ?? $category?->parent?->id;
                        $isActiveMain = $currentId === $mainCat->id || $parentId === $mainCat->id;
                    @endphp <li class="category-item group">
                        <div
                            class="flex items-center justify-between rounded-lg transition-all {{ $isActiveMain ? 'bg-[#1a4d43]/5' : 'hover:bg-gray-50' }}">
                            <a href="{{ route('category.show', $mainCat->slug) }}"
                                class="flex-grow py-2.5 px-3 {{ $isActiveMain ? 'text-[#1a4d43] font-bold' : 'text-gray-600' }}">
                                {{ $mainCat->name }} <span
                                    class="text-xs bg-gray-200 rounded-full px-2 py-0.5">{{ $mainCat->designs_count }}</span>
                            </a>
                            @if ($mainCat->children->isNotEmpty())
                                <button type="button" onclick="toggleCategory(this)"
                                    class="p-2.5 text-gray-400 hover:text-[#1a4d43] outline-none"> <svg
                                        class="w-4 h-4 transform transition-transform duration-300 {{ $isActiveMain ? 'rotate-180' : '' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg> </button>
                                @endif
                        </div>
                        @if ($mainCat->children->isNotEmpty())
                            <ul class="submenu pr-6 mt-1 space-y-1 {{ $isActiveMain ? '' : 'hidden' }}">
                                @foreach ($mainCat->children as $child)
                                    @php $isChildActive = $currentId === $child->id; @endphp <li> <a href="{{ route('category.show', $child->slug) }}"
                                            class="block py-2 px-3 text-sm rounded-md transition-colors {{ $isChildActive ? 'text-[#1a4d43] font-semibold bg-[#1a4d43]/10' : 'text-gray-500 hover:text-[#1a4d43] hover:bg-gray-50' }}">
                                            <span class="ml-1 opacity-50">{{ $isChildActive ? '●' : '○' }}</span>
                                            {{ $child->name }} <span
                                                class="text-xs bg-gray-200 rounded-full px-2 py-0.5">{{ $child->designs_count }}</span>
                                        </a> </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </aside>








        <!-- Gallery Area -->
        <main class="w-full md:w-3/4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-[#1a4d43]">
                    {{ isset($isSearchResult) ? $categoryName : $category?->name ?? 'تصفح التصاميم' }}</h1>
                <div class="relative">
                    <select onchange="location = this.value;" class="p-2 border border-gray-300 rounded-lg bg-white">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}"
                            {{ $sort === 'latest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}"
                            {{ $sort === 'popular' ? 'selected' : '' }}>الأكثر مشاهدة</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'featured']) }}"
                            {{ $sort === 'featured' ? 'selected' : '' }}>المميزة</option>
                    </select>
                </div>
            </div>


            @livewire('design-list', [
                'categoryId' => data_get($category, 'id'),
                'sort' => $sort ?? 'latest',
                'search' => $searchQuery ?? null,
            ])
        </main>
    </div>


    <div id="lightbox" class="fixed inset-0 bg-black/95 flex flex-col items-center justify-center z-50 hidden">
        <button onclick="closeLightbox()" class="absolute top-6 right-6 text-white text-4xl z-[60]">&times;</button>

        <div class="relative w-full max-w-5xl h-[70vh] flex items-center justify-center p-4">
            <div id="main-image-container" class="relative w-full max-w-5xl h-[70vh] flex items-center justify-center p-4">
                <img id="main-lightbox-img" src=""
                    class="max-w-full max-h-full object-contain rounded-lg transition-opacity duration-300 shadow-2xl"
                    onclick="toggleZoom(event);">
            </div>
        </div>

        <div class="w-full max-w-4xl px-4 mt-4">
            <div id="thumbnails-container" class="flex gap-2 overflow-x-auto py-4 scrollbar-hide justify-center">
            </div>
        </div>
    </div>
@endsection

@push('script')

    <script>
        function toggleCategory(button) {
            // العثور على القائمة الفرعية التابعة لهذا الزر
            const submenu = button.closest('li').querySelector('.submenu');
            const svg = button.querySelector('svg');

            if (submenu) {
                submenu.classList.toggle('hidden');
                svg.classList.toggle('rotate-180');
            }
        }
    </script>
    {{-- <script>
        function openLightbox(designId) {
            fetch(`/api/design/${designId}/images`)
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('lightbox-content');
                    container.innerHTML = '';

                    data.images.forEach(image => {
                        const img = document.createElement('img');
                        img.src = image.full;
                        img.className = 'w-full h-auto max-h-[80vh] object-contain rounded-lg';
                        container.appendChild(img);
                    });

                    document.getElementById('lightbox').classList.remove('hidden');
                });
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
        }

        document.getElementById('lightbox').addEventListener('click', function(e) {
            if (e.target === this) closeLightbox();
        });
    </script> --}}

    <script>
        function toggleZoom(e) {
            if (e) e.stopPropagation();

            const img = document.getElementById('main-lightbox-img');
            const container = document.getElementById('main-image-container');

            img.classList.toggle('zoomed');

            if (img.classList.contains('zoomed')) {
                container.classList.add('allow-scroll');
                // تأخير بسيط لضمان سلاسة الحركة
                setTimeout(() => {
                    img.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }, 100);
            } else {
                container.classList.remove('allow-scroll');
                // عند التصغير نرجع الصورة للمنتصف
                container.scrollTo(0, 0);
            }
        }

        function openLightbox(designId) {
            fetch(`/api/design/${designId}/images`)
                .then(response => response.json())
                .then(data => {
                    const mainImg = document.getElementById('main-lightbox-img');
                    const thumbContainer = document.getElementById('thumbnails-container');

                    thumbContainer.innerHTML = '';

                    if (data.images.length > 0) {
                        changeMainImage(data.images[0].full, 0);

                        data.images.forEach((image, index) => {
                            const thumb = document.createElement('img');
                            thumb.src = image.thumb || image.full;
                            thumb.className =
                                `w-20 h-20 object-cover rounded cursor-pointer opacity-50 hover:opacity-100 transition-all duration-200 thumb-item-${index}`;

                            thumb.onclick = (e) => {
                                e.stopPropagation(); // منع انتقال الضغطة للخلفية السوداء
                                changeMainImage(image.full, index);
                            };

                            thumbContainer.appendChild(thumb);
                        });

                        document.querySelector(`.thumb-item-0`).classList.add('thumb-active');
                    }

                    document.getElementById('lightbox').classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                });
        }

        function handleDesignClick(designId) {
            // 1. افتح الصورة فوراً
            if (typeof openLightbox === "function") {
                openLightbox(designId);
            }

            // 2. انتظر قليلاً ثم زد العداد عبر Livewire
            setTimeout(() => {
                // البحث عن مكون الـ Livewire في الصفحة واستدعاء الدالة منه
                let component = Livewire.find(
                    document.querySelector('[wire\\:id]').getAttribute('wire:id')
                );

                if (component) {
                    Livewire.dispatch('triggerIncrement', {
                        designId: designId
                    });
                    // component.call('incrementViewCount', designId);

                    // إرسال حدث للـ Alpine لزيادة الرقم في الواجهة
                    // window.dispatchEvent(new CustomEvent('update-count-' + designId));
                }
            }, 500); // تأخير نصف ثانية ليتم التأكد من رؤية الصورة
        }

        function changeMainImage(fullUrl, index) {
            const mainImg = document.getElementById('main-lightbox-img');
            mainImg.style.opacity = '0';

            setTimeout(() => {
                mainImg.src = fullUrl;
                mainImg.style.opacity = '1';
            }, 200);

            document.querySelectorAll('#thumbnails-container img').forEach(img => img.classList.remove('thumb-active'));
            const activeThumb = document.querySelector(`.thumb-item-${index}`);
            if (activeThumb) activeThumb.classList.add('thumb-active');
        }

        // دالة الإغلاق الموحدة
        // function closeLightbox() {
        //     const lightbox = document.getElementById('lightbox');
        //     lightbox.classList.add('hidden');
        //     document.body.style.overflow = 'auto';
        //     // تصفير الصورة لتجنب ظهور الصورة القديمة عند فتح تصميم آخر
        //     document.getElementById('main-lightbox-img').src = '';
        // }
        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            const img = document.getElementById('main-lightbox-img');
            const container = document.getElementById('main-image-container');

            lightbox.classList.add('hidden');
            document.body.style.overflow = 'auto';

            // إعادة كل شيء لأصله فوراً
            img.classList.remove('zoomed');
            container.classList.remove('allow-scroll');
            img.src = '';
            container.scrollTo(0, 0);
        }

        // إضافة المستمعات عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', () => {
            const lightbox = document.getElementById('lightbox');
            const mainContainer = document.getElementById('main-image-container');

            // الضغط على مفتاح Esc للخروج
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                    closeLightbox();
                }
            });

            // ضغط على السواد الخارجي
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) closeLightbox();
            });

            // ضغط على الفراغ المحيط بالصورة الكبيرة
            mainContainer.addEventListener('click', (e) => {
                if (e.target === mainContainer) closeLightbox();
            });
        });
    </script>
@endpush
