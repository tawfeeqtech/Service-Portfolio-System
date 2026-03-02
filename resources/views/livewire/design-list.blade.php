<div>

    @if ($search)
    {{-- في لايف واير نستخدم المتغير المعرف بـ public $search --}}
    <div class="mb-4 text-gray-500 italic">
        تم العثور على ({{ $designs->total() }}) تصميم يطابق بحثك..
    </div>
    @endif

    <div wire:loading class="text-sm text-[#1a4d43] mb-2 animate-pulse">
        جاري تحديث النتائج...
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        @forelse($designs as $design)
        @php $viewed = session()->has('viewed_design_' . $design->id); @endphp
            @php $cover = $design->cover_image; @endphp

            {{-- أضفنا x-data هنا لتتحكم في العداد داخل هذا الكرت فقط --}}
            <div x-data="{ count: {{ $design->view_count }}, hasViewed: {{ $viewed ? 'true' : 'false' }} }"
                x-on:update-count-{{ $design->id }}.window="if(!hasViewed) { count++; hasViewed = true; }" class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">

                <div class="relative aspect-[4/5] overflow-hidden bg-gray-200">
                    <img src="{{ $cover ? $cover->getUrl('thumb') : asset('placeholder.jpg') }}"
                        alt="{{ $design->title }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover cursor-pointer transition-transform duration-500 group-hover:scale-110"
                        {{-- التعديل هنا: نزيد العداد محلياً ثم نستدعي السيرفر ثم نفتح الصورة --}}
                        @click.stop.prevent="handleDesignClick({{ $design->id }})">

                    {{-- شارة عدد المشاهدات مع التحديث الفوري --}}
                    <div class="absolute top-3 right-3 z-10">
                        <div
                            class="flex items-center gap-1.5 px-2.5 py-1 bg-black/40 backdrop-blur-md text-white rounded-full text-[11px] font-medium border border-white/20 transition-opacity duration-300">
                            <svg :class="hasViewed ? 'text-green-400' : 'text-gray-200'" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-gray-200" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span x-text="count" :class="hasViewed ? 'count-up' : ''"></span> {{-- هنا يظهر الرقم المحدث فوراً --}}
                        </div>
                    </div>

                    <div
                        class="absolute inset-0 bg-black/5 group-hover:bg-transparent pointer-events-none transition-colors">
                    </div>
                </div>

                <div class="p-3 md:p-4 text-center">
                    <h3 class="font-semibold text-sm md:text-base text-gray-800 truncate">{{ $design->title }}</h3>
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-500 py-12">لا توجد تصاميم حالياً.</p>
        @endforelse
    </div>

    @if ($designs->hasMorePages())
        <div class="flex justify-center mt-10">
            <button wire:click="loadMore" wire:loading.attr="disabled"
                class="flex items-center gap-2 px-8 py-3 bg-[#2D6A4F] text-white rounded-xl
               hover:bg-[#1B4332] transition-all shadow-lg group
               cursor-pointer active:scale-95 disabled:cursor-not-allowed disabled:opacity-70">

                <span wire:loading.remove>عرض المزيد</span>
                <span wire:loading>جاري التحميل...</span>

                <svg wire:loading.remove xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
        </div>
    @endif
</div>
