@extends('layouts.app')
@section('title', $post->meta_title ?? $post->title)
@section('content')

<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('blog') }}" class="text-red-200 hover:text-white text-sm flex items-center gap-2 mb-4 transition-colors">
            ← Kembali ke Blog
        </a>
        <div class="flex items-center gap-3 mb-4 text-xs">
            @if($post->category)
            <span class="bg-white/20 text-white font-semibold px-3 py-1 rounded-full">{{ $post->category->name }}</span>
            @endif
            <span class="text-red-200">{{ $post->published_at?->format('d M Y') }} · {{ $post->views }} views</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight">{{ $post->title }}</h1>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <article class="lg:col-span-2">
                @if($post->thumbnail)
                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full rounded-2xl mb-8 object-cover h-72">
                @endif
                <div class="prose prose-lg max-w-none text-gray-700 prose-headings:text-gray-900 prose-a:text-maroon-900">
                    {!! $post->content !!}
                </div>
            </article>
            <aside>
                <!-- CTA Sidebar -->
                <div class="gradient-maroon rounded-2xl p-6 text-white mb-6">
                    <h3 class="font-bold text-xl mb-3">Butuh Kitchen Set?</h3>
                    <p class="text-red-100 text-sm mb-5">Hitung estimasi harga sekarang atau konsultasi langsung dengan tim kami.</p>
                    <a href="{{ route('kalkulator') }}" class="bg-white text-maroon-900 font-bold py-3 px-5 rounded-xl block text-center hover:bg-gray-100 transition-all mb-3">
                        Kalkulator Harga
                    </a>
                    @if($setting->whatsapp ?? null)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank"
                       class="bg-green-500 text-white font-bold py-3 px-5 rounded-xl block text-center hover:bg-green-600 transition-all">
                        Chat WhatsApp
                    </a>
                    @endif
                </div>

                @if($related->isNotEmpty())
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Artikel Lainnya</h4>
                    <div class="space-y-4">
                        @foreach($related as $item)
                        <a href="{{ route('blog.detail', $item->slug) }}" class="flex gap-4 group">
                            @if($item->thumbnail)
                            <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="w-20 h-16 rounded-xl object-cover flex-shrink-0">
                            @endif
                            <div>
                                <h5 class="font-semibold text-gray-900 text-sm line-clamp-2 group-hover:text-maroon-900 transition-colors">{{ $item->title }}</h5>
                                <p class="text-xs text-gray-400 mt-1">{{ $item->published_at?->format('d M Y') }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
