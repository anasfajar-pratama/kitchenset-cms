@extends('layouts.app')
@section('title', $portfolio->name . ' - Portfolio')
@section('content')

<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('portfolio') }}" class="text-red-200 hover:text-white text-sm flex items-center gap-2 mb-4 transition-colors">
            ← Kembali ke Portfolio
        </a>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $portfolio->name }}</h1>
        @if($portfolio->location)
        <p class="text-red-100 mt-2">📍 {{ $portfolio->location }}</p>
        @endif
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                @if($portfolio->thumbnail)
                <img src="{{ asset('storage/' . $portfolio->thumbnail) }}" alt="{{ $portfolio->name }}" class="w-full rounded-2xl mb-6 object-cover h-80">
                @endif
                @if($portfolio->images->isNotEmpty())
                <div class="grid grid-cols-2 gap-4 mb-6">
                    @foreach($portfolio->images as $img)
                    <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? $portfolio->name }}" class="rounded-xl w-full h-48 object-cover hover:scale-105 transition-transform cursor-pointer">
                    @endforeach
                </div>
                @endif
                @if($portfolio->description)
                <div class="prose max-w-none text-gray-600">{!! $portfolio->description !!}</div>
                @endif
            </div>
            <div>
                <div class="bg-gray-50 rounded-2xl p-6 mb-6">
                    <h3 class="font-bold text-gray-900 mb-4">Info Project</h3>
                    <dl class="space-y-3 text-sm">
                        @if($portfolio->category)
                        <div><dt class="text-gray-500">Kategori</dt><dd class="font-semibold text-gray-900">{{ $portfolio->category }}</dd></div>
                        @endif
                        @if($portfolio->location)
                        <div><dt class="text-gray-500">Lokasi</dt><dd class="font-semibold text-gray-900">{{ $portfolio->location }}</dd></div>
                        @endif
                        @if($portfolio->completed_at)
                        <div><dt class="text-gray-500">Selesai</dt><dd class="font-semibold text-gray-900">{{ $portfolio->completed_at->format('M Y') }}</dd></div>
                        @endif
                    </dl>
                </div>
                <a href="{{ route('kalkulator') }}" class="gradient-maroon text-white font-bold py-4 px-6 rounded-2xl block text-center hover:opacity-90 transition-all mb-4">
                    Hitung Estimasi Harga
                </a>
                @if($setting->whatsapp ?? null)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}?text={{ urlencode('Halo, saya tertarik dengan project ' . $portfolio->name . '. Bisakah saya mendapat informasi lebih lanjut?') }}"
                   target="_blank"
                   class="bg-green-500 text-white font-bold py-4 px-6 rounded-2xl block text-center hover:bg-green-600 transition-all">
                    Konsultasi via WhatsApp
                </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
