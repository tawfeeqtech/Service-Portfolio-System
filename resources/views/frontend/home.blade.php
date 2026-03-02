@extends('layouts.app')

@section('title', 'معرض تصاميم غايتك | إبداع بلا حدود')

@section('content')
    <section class="bg-[#1a4d43] py-16 md:py-24 text-center relative overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <h1 class="text-4xl md:text-6xl font-black text-white mb-6 tracking-tight">
            استكشف عالم التصميم
        </h1>
        <p class="text-white/70 text-lg md:text-xl mb-12 max-w-2xl mx-auto leading-relaxed">
            نحول أفكارك إلى واقع بصري ملموس من خلال تشكيلة واسعة من التصاميم المبتكرة
        </p>

        <div class="max-w-2xl mx-auto relative group">
            <form action="{{ route('search') }}" method="GET" class="relative flex items-center bg-white rounded-2xl p-1.5 shadow-2xl transition-all focus-within:ring-4 focus-within:ring-teal-500/20">

                <div class="absolute right-6 text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                <input type="text" name="q" value="{{ request('q') }}" placeholder="ما الذي تبحث عنه؟"
                    class="w-full h-14 bg-transparent pr-14 pl-4 text-gray-900 text-lg outline-none placeholder:text-gray-400">

                <button type="submit"
                    class="bg-[#1a4d43] hover:bg-[#236357] text-white px-8 h-14 rounded-xl font-bold transition-all active:scale-95 flex items-center justify-center whitespace-nowrap">
                    بحث
                </button>
            </form>
        </div>
    </div>
</section>
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center mb-12">
                <h2 class="text-3xl font-black text-[#1a4d43]">خدماتنا الإبداعية</h2>
                <div class="w-16 h-1.5 bg-teal-500 mt-3 rounded-full"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                @foreach ($mainCategories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="group">
                        <div
                            class="relative bg-gray-50 rounded-[2.5rem] p-6 md:p-10 transition-all duration-500 hover:bg-white hover:shadow-[0_30px_60px_rgba(26,77,67,0.12)] flex flex-col items-center text-center h-full border border-transparent hover:border-teal-100">
                            <div
                                class="mb-6 p-4 bg-white rounded-3xl shadow-sm transform transition-transform duration-500 group-hover:scale-110 group-hover:rotate-3">
                                <img src="{{ asset('storage/' . $category->icon) }}" alt="{{ $category->name }}"
                                    class="h-12 w-12 md:h-16 md:w-16 object-contain">
                            </div>
                            <h3
                                class="text-lg md:text-xl font-bold text-[#1a4d43] group-hover:text-teal-600 transition-colors">
                                {{ $category->name }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-10 bg-[#fbfcfc]">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-black text-[#1a4d43]">دليل الأقسام التفصيلي</h2>
                <p class="text-gray-500 mt-4">تصفح مئات النماذج حسب التخصص المطلوب</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 items-stretch" dir="rtl">
                @foreach ($mainCategories as $category)
                    <div
                        class="group bg-white rounded-[2rem] p-7 shadow-[0_10px_30px_rgba(0,0,0,0.02)] border border-gray-100 flex flex-col h-full justify-between transition-all duration-500 hover:shadow-xl hover:border-teal-50">
                        <div>
                            <div class="flex justify-between items-start mb-8">
                                <div class="text-right">
                                    <h3 class="font-bold text-xl text-[#1a4d43] leading-tight mb-1">{{ $category->name }}
                                    </h3>
                                    <span
                                        class="inline-block px-2 py-0.5 bg-teal-50 text-teal-700 text-[10px] rounded-md font-bold">
                                        {{ $category->subs_count }} قسم فرعي
                                    </span>
                                </div>

                                <div class="flex bg-gray-50 p-1 rounded-xl border border-gray-100 shadow-inner">
                                    <button onclick="sortSpecificList(this, 'designs')"
                                        class="p-2 rounded-lg transition-all bg-white shadow-sm text-[#1a4d43] hover:scale-105"
                                        title="العدد">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 6h16M4 12h16m-7 6h7"></path>
                                        </svg>
                                    </button>
                                    <button onclick="sortSpecificList(this, 'views')"
                                        class="p-2 rounded-lg transition-all text-gray-400 hover:text-[#1a4d43] hover:scale-105"
                                        title="المشاهدات">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-2 sub-category-list">
                                @foreach ($category->children as $index => $child)
                                    <a href="{{ route('category.show', $child->slug) }}"
                                        class="sub-item {{ $index >= 4 ? 'hidden' : '' }} flex items-center justify-between p-3 rounded-2xl bg-gray-50/50 hover:bg-teal-50 group/item transition-all duration-300"
                                        data-designs="{{ $child->designs_count }}"
                                        data-views="{{ $child->designs_sum_view_count ?? 0 }}">
                                        <span
                                            class="text-sm font-medium text-gray-600 group-hover/item:text-[#1a4d43]">{{ $child->name }}</span>
                                        <span
                                            class="text-[10px] font-bold px-2 py-1 bg-white text-gray-400 rounded-lg shadow-sm counter-label">
                                            {{ $child->designs_count }} تصميم
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-8">
                            <a href="{{ route('category.show', $category->slug) }}"
                                class="w-full py-4 bg-gray-50 text-[#1a4d43] rounded-2xl text-xs font-black uppercase tracking-widest flex items-center justify-center gap-2 hover:bg-[#1a4d43] hover:text-white transition-all duration-300 group/btn shadow-sm">
                                <span>استكشاف الكل</span>
                                <svg class="w-4 h-4 transition-transform group-hover/btn:-translate-x-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        function sortSpecificList(btn, type) {
            const card = btn.closest('.group');
            const list = card.querySelector('.sub-category-list');
            const items = Array.from(list.querySelectorAll('.sub-item'));

            // تغيير حالة الأزرار البصرية
            btn.parentElement.querySelectorAll('button').forEach(b => {
                b.classList.remove('bg-white', 'shadow-sm', 'text-[#1a4d43]');
                b.classList.add('text-gray-400');
            });
            btn.classList.add('bg-white', 'shadow-sm', 'text-[#1a4d43]');
            btn.classList.remove('text-gray-400');

            // منطق الفرز
            items.sort((a, b) => {
                const valA = parseFloat(a.getAttribute('data-' + type)) || 0;
                const valB = parseFloat(b.getAttribute('data-' + type)) || 0;
                return valB - valA;
            });

            // تحديث العناصر وإعادة العرض
            items.forEach((item, index) => {
                list.appendChild(item);

                // إظهار أول 4 فقط
                if (index < 4) {
                    item.classList.remove('hidden');
                    item.classList.add('flex');
                } else {
                    item.classList.add('hidden');
                    item.classList.remove('flex');
                }

                // تحديث تسمية العداد
                const label = item.querySelector('.counter-label');
                if (type === 'designs') {
                    label.innerText = (item.getAttribute('data-designs') || 0) + ' تصميم';
                } else {
                    label.innerText = (item.getAttribute('data-views') || 0) + ' مشاهدة';
                }
            });
        }
    </script>
@endpush
