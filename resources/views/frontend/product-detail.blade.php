@extends('layouts.app')
@section('title', $product->name)
@section('content')

<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('products') }}" class="text-red-200 hover:text-white text-sm flex items-center gap-2 mb-4 transition-colors">
            ← Kembali ke Produk
        </a>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $product->name }}</h1>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                @if($product->thumbnail)
                <img src="{{ asset('uploads/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="w-full rounded-2xl mb-6 object-cover h-80">
                @endif
                @if($product->images->isNotEmpty())
                <div class="grid grid-cols-3 gap-3 mb-6">
                    @foreach($product->images as $img)
                    <img src="{{ asset('uploads/' . $img->image) }}" alt="{{ $product->name }}" class="rounded-xl w-full h-32 object-cover hover:scale-105 transition-transform cursor-pointer">
                    @endforeach
                </div>
                @endif
                @if($product->description)
                <div class="prose max-w-none text-gray-600">{!! $product->description !!}</div>
                @endif
            </div>
            <div>
                <div class="bg-gray-50 rounded-2xl p-6 mb-4 sticky top-20">
                    <h3 class="font-bold text-gray-900 text-xl mb-2">{{ $product->name }}</h3>
                    @if($product->category)
                    <span class="text-xs font-semibold text-maroon-900 bg-maroon-50 px-3 py-1 rounded-full">{{ $product->category }}</span>
                    @endif
                    <div class="mt-6 space-y-3">
                        <a href="{{ route('kalkulator') }}" class="gradient-maroon text-white font-bold py-4 px-6 rounded-2xl block text-center hover:opacity-90 transition-all">
                            Hitung Estimasi Harga
                        </a>
                        @if($setting->whatsapp ?? null)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->name . '. Bisakah saya mendapat informasi lebih lanjut?') }}"
                           target="_blank"
                           class="bg-green-500 text-white font-bold py-4 px-6 rounded-2xl block text-center hover:bg-green-600 transition-all">
                            Tanya via WhatsApp
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if($related->isNotEmpty())
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Produk Lainnya</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($related as $item)
                <a href="{{ route('product.detail', $item->slug) }}" class="group bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="h-40 overflow-hidden">
                        @if($item->thumbnail)
                            <img src="{{ asset('uploads/' . $item->thumbnail) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        @else
                            <div class="w-full h-full gradient-maroon"></div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 text-sm line-clamp-2">{{ $item->name }}</h4>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
