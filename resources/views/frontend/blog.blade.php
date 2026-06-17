@extends('layouts.app')
@section('title', 'Blog & Inspirasi - ' . ($setting->company_name ?? 'Kitchen Set Indonesia'))
@section('content')

<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Blog & Inspirasi</h1>
        <p class="text-red-100 text-lg">Tips, inspirasi, dan panduan memilih kitchen set terbaik</p>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($posts->isEmpty())
        <div class="text-center py-20 text-gray-400">
            <p class="text-lg">Belum ada artikel yang dipublikasikan.</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <a href="{{ route('blog.detail', $post->slug) }}" class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all" data-aos="fade-up">
                @if($post->thumbnail)
                <div class="h-52 overflow-hidden">
                    <img src="{{ asset('uploads/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-3 text-xs text-gray-400">
                        @if($post->category)
                        <span class="bg-maroon-50 text-maroon-900 font-semibold px-3 py-1 rounded-full">{{ $post->category->name }}</span>
                        @endif
                        <span>{{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-maroon-900 transition-colors text-lg">{{ $post->title }}</h3>
                    <p class="text-gray-500 text-sm line-clamp-3">{!! strip_tags($post->content) !!}</p>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-12">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
