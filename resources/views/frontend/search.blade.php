@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-center text-[#1a4d43] mb-8">نتائج البحث لـ "{{ $query }}"</h1>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
        @forelse($designs as $design)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <img src="{{ Storage::url($design->thumbnail_path) }}" alt="{{ $design->title }}" class="w-full h-40 object-cover">
                <div class="p-4 text-center">
                    <h3 class="font-medium text-gray-800">{{ Str::limit($design->title, 20) }}</h3>
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-gray-600">لا توجد نتائج.</p>
        @endforelse
    </div>

    {{ $designs->links() }}
</div>
@endsection
