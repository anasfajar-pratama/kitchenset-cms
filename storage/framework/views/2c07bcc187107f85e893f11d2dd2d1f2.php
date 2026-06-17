<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo e($setting->meta_description ?? 'Kitchen Set Custom Berkualitas'); ?>">
    <title><?php echo $__env->yieldContent('title', $setting->company_name ?? 'Kitchen Set Indonesia'); ?></title>

    <!-- Favicon -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->favicon ?? null): ?>
    <link rel="icon" href="<?php echo e(asset('uploads/' . $setting->favicon)); ?>" type="image/x-icon">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            50:  '#fdf2f4',
                            100: '#fce7eb',
                            200: '#f9d0d8',
                            300: '#f5a9b8',
                            400: '#ee7490',
                            500: '#e44f6e',
                            600: '#cc2d52',
                            700: '#ab1f41',
                            800: '#900038',
                            900: '#800020',
                            950: '#4a0013',
                        },
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-maroon { background: linear-gradient(135deg, #800020 0%, #4a0013 100%); }
        .text-gradient { background: linear-gradient(135deg, #800020, #cc2d52); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .swiper-pagination-bullet-active { background: #800020 !important; }
        .swiper-button-next, .swiper-button-prev { color: #800020 !important; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<?php
    $isHomePage = request()->routeIs('home');
?>
<body class="bg-white text-gray-800" x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 60">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
     :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'navbar-glass shadow-sm' : 'bg-transparent'"
     x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->logo ?? null): ?>
                    <img src="<?php echo e(asset('uploads/' . $setting->logo)); ?>" alt="<?php echo e($setting->company_name); ?>" class="h-10 w-auto">
                <?php else: ?>
                    <div class="w-9 h-9 gradient-maroon rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <span class="font-bold text-lg" :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'text-maroon-900' : 'text-white'"><?php echo e($setting->company_name ?? 'KitchenSet'); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center gap-1">
                <a href="<?php echo e(route('home')); ?>" class="text-sm font-medium px-4 py-2 rounded-full transition-colors" :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'text-gray-600 hover:text-maroon-900 hover:bg-maroon-50' : 'text-white/80 hover:text-white hover:bg-white/10'">Beranda</a>
                <a href="<?php echo e(route('products')); ?>" class="text-sm font-medium px-4 py-2 rounded-full transition-colors" :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'text-gray-600 hover:text-maroon-900 hover:bg-maroon-50' : 'text-white/80 hover:text-white hover:bg-white/10'">Produk</a>
                <a href="<?php echo e(route('portfolio')); ?>" class="text-sm font-medium px-4 py-2 rounded-full transition-colors" :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'text-gray-600 hover:text-maroon-900 hover:bg-maroon-50' : 'text-white/80 hover:text-white hover:bg-white/10'">Portfolio</a>
                <a href="<?php echo e(route('blog')); ?>" class="text-sm font-medium px-4 py-2 rounded-full transition-colors" :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'text-gray-600 hover:text-maroon-900 hover:bg-maroon-50' : 'text-white/80 hover:text-white hover:bg-white/10'">Blog</a>
                <a href="<?php echo e(route('kalkulator')); ?>" class="text-sm font-medium px-4 py-2 rounded-full transition-colors" :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'text-gray-600 hover:text-maroon-900 hover:bg-maroon-50' : 'text-white/80 hover:text-white hover:bg-white/10'">Kalkulator</a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
                <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>"
                   target="_blank"
                   class="ml-3 gradient-maroon text-white text-sm font-semibold px-5 py-2.5 rounded-full hover:opacity-90 transition-all hover:scale-105 flex items-center gap-2 shadow-lg shadow-maroon-900/20">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M11.5 2C6.253 2 2 6.253 2 11.5c0 1.958.577 3.779 1.565 5.31L2 22l5.35-1.541A9.449 9.449 0 0 0 11.5 21C16.747 21 21 16.747 21 11.5S16.747 2 11.5 2zm0 17.13a7.605 7.605 0 0 1-3.876-1.063l-.278-.165-2.886.832.78-2.814-.18-.289A7.572 7.572 0 0 1 3.87 11.5c0-4.21 3.42-7.63 7.63-7.63 4.211 0 7.631 3.42 7.631 7.63 0 4.21-3.42 7.63-7.631 7.63z"/></svg>
                    Konsultasi
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="lg:hidden p-2 rounded-lg transition-colors" :class="(scrolled || <?php echo e($isHomePage ? 'false' : 'true'); ?>) ? 'text-gray-600 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition class="lg:hidden bg-white/95 backdrop-blur-md border-t border-gray-100 px-4 py-4 space-y-2 shadow-lg">
        <a href="<?php echo e(route('home')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900 px-4 py-2.5 rounded-xl hover:bg-maroon-50 transition-colors">Beranda</a>
        <a href="<?php echo e(route('products')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900 px-4 py-2.5 rounded-xl hover:bg-maroon-50 transition-colors">Produk</a>
        <a href="<?php echo e(route('portfolio')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900 px-4 py-2.5 rounded-xl hover:bg-maroon-50 transition-colors">Portfolio</a>
        <a href="<?php echo e(route('blog')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900 px-4 py-2.5 rounded-xl hover:bg-maroon-50 transition-colors">Blog</a>
        <a href="<?php echo e(route('kalkulator')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900 px-4 py-2.5 rounded-xl hover:bg-maroon-50 transition-colors">Kalkulator</a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
        <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>" target="_blank"
           class="block gradient-maroon text-white text-sm font-semibold px-4 py-2.5 rounded-full text-center mt-3 shadow-lg shadow-maroon-900/20">
            Konsultasi via WhatsApp
        </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="pt-16 lg:pt-20">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-gray-800">
            <!-- Brand -->
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 gradient-maroon rounded-xl flex items-center justify-center shadow-lg shadow-maroon-900/30">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    </div>
                    <span class="text-white font-bold text-xl"><?php echo e($setting->company_name ?? 'Kitchen Set Indonesia'); ?></span>
                </div>
                <p class="text-sm leading-relaxed mb-5 text-gray-400"><?php echo e($setting->tagline ?? 'Kitchen Set Custom Berkualitas Untuk Rumah Impian Anda'); ?></p>
                <div class="space-y-2 text-sm">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->address ?? null): ?>
                    <p class="flex items-start gap-3 text-gray-400">
                        <svg class="w-4 h-4 mt-0.5 text-maroon-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <?php echo e($setting->address); ?>

                    </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->phone ?? null): ?>
                    <p class="flex items-center gap-3 text-gray-400">
                        <svg class="w-4 h-4 text-maroon-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <?php echo e($setting->phone); ?>

                    </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->email ?? null): ?>
                    <p class="flex items-center gap-3 text-gray-400">
                        <svg class="w-4 h-4 text-maroon-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <?php echo e($setting->email); ?>

                    </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Links -->
            <div class="lg:col-span-3">
                <h4 class="text-white font-semibold mb-5">Menu</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition-colors flex items-center gap-2 group"><span class="w-1 h-1 rounded-full bg-maroon-400 group-hover:w-2 transition-all"></span>Beranda</a></li>
                    <li><a href="<?php echo e(route('products')); ?>" class="hover:text-white transition-colors flex items-center gap-2 group"><span class="w-1 h-1 rounded-full bg-maroon-400 group-hover:w-2 transition-all"></span>Produk</a></li>
                    <li><a href="<?php echo e(route('portfolio')); ?>" class="hover:text-white transition-colors flex items-center gap-2 group"><span class="w-1 h-1 rounded-full bg-maroon-400 group-hover:w-2 transition-all"></span>Portfolio</a></li>
                    <li><a href="<?php echo e(route('blog')); ?>" class="hover:text-white transition-colors flex items-center gap-2 group"><span class="w-1 h-1 rounded-full bg-maroon-400 group-hover:w-2 transition-all"></span>Blog</a></li>
                    <li><a href="<?php echo e(route('kalkulator')); ?>" class="hover:text-white transition-colors flex items-center gap-2 group"><span class="w-1 h-1 rounded-full bg-maroon-400 group-hover:w-2 transition-all"></span>Kalkulator Harga</a></li>
                </ul>
            </div>

            <!-- News letter & Social -->
            <div class="lg:col-span-4">
                <h4 class="text-white font-semibold mb-4">Ikuti Kami</h4>
                <div class="flex flex-wrap gap-3 mb-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->instagram ?? null): ?>
                    <a href="<?php echo e($setting->instagram); ?>" target="_blank" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-to-br hover:from-purple-500 hover:to-pink-500 flex items-center justify-center transition-all hover:scale-110 hover:-translate-y-1" aria-label="Instagram">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->facebook ?? null): ?>
                    <a href="<?php echo e($setting->facebook); ?>" target="_blank" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-blue-600 flex items-center justify-center transition-all hover:scale-110 hover:-translate-y-1" aria-label="Facebook">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->youtube ?? null): ?>
                    <a href="<?php echo e($setting->youtube); ?>" target="_blank" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-red-600 flex items-center justify-center transition-all hover:scale-110 hover:-translate-y-1" aria-label="YouTube">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->tiktok ?? null): ?>
                    <a href="<?php echo e($setting->tiktok); ?>" target="_blank" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-to-br hover:from-pink-400 hover:to-blue-500 flex items-center justify-center transition-all hover:scale-110 hover:-translate-y-1" aria-label="TikTok">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <h4 class="text-white font-semibold mb-3">Dapatkan Inspirasi</h4>
                <p class="text-xs text-gray-400 mb-3">Dapatkan tips & inspirasi kitchen set terbaru via email.</p>
                <form class="flex gap-2" onsubmit="event.preventDefault(); alert('Fitur newsletter segera hadir!')">
                    <input type="email" placeholder="Email Anda" class="flex-1 bg-gray-800 text-white text-sm rounded-xl px-4 py-2.5 border border-gray-700 focus:outline-none focus:border-maroon-500 placeholder-gray-500">
                    <button type="submit" class="gradient-maroon text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:opacity-90 transition-all hover:scale-105 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center justify-between pt-8 text-sm text-gray-500">
            <p>&copy; <?php echo e(date('Y')); ?> <?php echo e($setting->company_name ?? 'Kitchen Set Indonesia'); ?>. All rights reserved.</p>
            <a href="/admin" class="hover:text-gray-300 mt-2 md:mt-0 transition-colors flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Admin Panel
            </a>
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
<a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>"
   target="_blank"
   class="group fixed bottom-6 right-6 z-50 flex items-center gap-3" x-data="{ showTooltip: false }" @mouseenter="showTooltip = true" @mouseleave="showTooltip = false">
    <span x-show="showTooltip" x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 translate-x-4" class="bg-white text-gray-800 text-xs font-medium px-3 py-1.5 rounded-lg shadow-lg whitespace-nowrap">
        Ada yang bisa kami bantu?
    </span>
    <div class="w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform wa-pulse">
        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
            <path d="M11.5 2C6.253 2 2 6.253 2 11.5c0 1.958.577 3.779 1.565 5.31L2 22l5.35-1.541A9.449 9.449 0 0 0 11.5 21C16.747 21 21 16.747 21 11.5S16.747 2 11.5 2zm0 17.13a7.605 7.605 0 0 1-3.876-1.063l-.278-.165-2.886.832.78-2.814-.18-.289A7.572 7.572 0 0 1 3.87 11.5c0-4.21 3.42-7.63 7.63-7.63 4.211 0 7.631 3.42 7.631 7.63 0 4.21-3.42 7.63-7.631 7.63z"/>
        </svg>
    </div>
</a>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' });</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH F:\kitchenset-cms\resources\views/layouts/app.blade.php ENDPATH**/ ?>