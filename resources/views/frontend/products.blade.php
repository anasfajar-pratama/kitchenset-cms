@extends('layouts.app')
@section('title', 'Produk Kitchen Set - ' . ($setting->company_name ?? 'Kitchen Set Indonesia'))
@section('content')

<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Produk Kitchen Set</h1>
        <p class="text-red-100 text-lg">Berbagai pilihan kitchen set custom berkualitas tinggi</p>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($products->isEmpty())
        <div class="text-center py-20 text-gray-400">
            <p class="text-lg">Belum ada produk yang ditampilkan.</p>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
            <a href="{{ route('product.detail', $product->slug) }}" class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all" data-aos="fade-up">
                <div class="overflow-hidden h-60 bg-gray-100">
                    @if($product->thumbnail)
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full gradient-maroon flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    @if($product->category)
                    <span class="text-xs font-semibold text-maroon-900 bg-maroon-50 px-3 py-1 rounded-full">{{ $product->category }}</span>
                    @endif
                    <h3 class="font-bold text-gray-900 text-lg mt-3 mb-2">{{ $product->name }}</h3>
                    @if($product->description)
                    <p class="text-gray-500 text-sm line-clamp-2">{!! strip_tags($product->description) !!}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-12">{{ $products->links() }}</div>
        @endif
    </div>
</section>
@endsection
