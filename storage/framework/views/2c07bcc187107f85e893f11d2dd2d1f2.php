<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo e($setting->meta_description ?? 'Kitchen Set Custom Berkualitas'); ?>">
    <title><?php echo $__env->yieldContent('title', $setting->company_name ?? 'Kitchen Set Indonesia'); ?></title>

    <!-- Favicon -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->favicon ?? null): ?>
    <link rel="icon" href="<?php echo e(asset('storage/' . $setting->favicon)); ?>" type="image/x-icon">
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
<body class="bg-white text-gray-800">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->logo ?? null): ?>
                    <img src="<?php echo e(asset('storage/' . $setting->logo)); ?>" alt="<?php echo e($setting->company_name); ?>" class="h-10 w-auto">
                <?php else: ?>
                    <div class="w-9 h-9 gradient-maroon rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <span class="font-bold text-maroon-900 text-lg"><?php echo e($setting->company_name ?? 'KitchenSet'); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a href="<?php echo e(route('home')); ?>" class="text-sm font-medium text-gray-600 hover:text-maroon-900 transition-colors">Beranda</a>
                <a href="<?php echo e(route('products')); ?>" class="text-sm font-medium text-gray-600 hover:text-maroon-900 transition-colors">Produk</a>
                <a href="<?php echo e(route('portfolio')); ?>" class="text-sm font-medium text-gray-600 hover:text-maroon-900 transition-colors">Portfolio</a>
                <a href="<?php echo e(route('blog')); ?>" class="text-sm font-medium text-gray-600 hover:text-maroon-900 transition-colors">Blog</a>
                <a href="<?php echo e(route('kalkulator')); ?>" class="text-sm font-medium text-gray-600 hover:text-maroon-900 transition-colors">Kalkulator</a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
                <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>"
                   target="_blank"
                   class="gradient-maroon text-white text-sm font-semibold px-5 py-2 rounded-full hover:opacity-90 transition-opacity flex items-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M11.5 2C6.253 2 2 6.253 2 11.5c0 1.958.577 3.779 1.565 5.31L2 22l5.35-1.541A9.449 9.449 0 0 0 11.5 21C16.747 21 21 16.747 21 11.5S16.747 2 11.5 2zm0 17.13a7.605 7.605 0 0 1-3.876-1.063l-.278-.165-2.886.832.78-2.814-.18-.289A7.572 7.572 0 0 1 3.87 11.5c0-4.21 3.42-7.63 7.63-7.63 4.211 0 7.631 3.42 7.631 7.63 0 4.21-3.42 7.63-7.631 7.63z"/></svg>
                    Konsultasi
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition class="md:hidden bg-white border-t border-gray-100 px-4 py-4 space-y-3">
        <a href="<?php echo e(route('home')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900">Beranda</a>
        <a href="<?php echo e(route('products')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900">Produk</a>
        <a href="<?php echo e(route('portfolio')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900">Portfolio</a>
        <a href="<?php echo e(route('blog')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900">Blog</a>
        <a href="<?php echo e(route('kalkulator')); ?>" class="block text-sm font-medium text-gray-700 hover:text-maroon-900">Kalkulator</a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
        <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>" target="_blank"
           class="block gradient-maroon text-white text-sm font-semibold px-4 py-2 rounded-full text-center">
            Konsultasi via WhatsApp
        </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="pt-16">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-gray-800">
            <!-- Brand -->
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 gradient-maroon rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    </div>
                    <span class="text-white font-bold text-xl"><?php echo e($setting->company_name ?? 'Kitchen Set Indonesia'); ?></span>
                </div>
                <p class="text-sm leading-relaxed mb-4"><?php echo e($setting->tagline ?? 'Kitchen Set Custom Berkualitas Untuk Rumah Impian Anda'); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->address ?? null): ?>
                <p class="text-sm text-gray-400"><?php echo e($setting->address); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->phone ?? null): ?>
                <p class="text-sm text-gray-400 mt-2">📞 <?php echo e($setting->phone); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->email ?? null): ?>
                <p class="text-sm text-gray-400">✉️ <?php echo e($setting->email); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Links -->
            <div>
                <h4 class="text-white font-semibold mb-4">Menu</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="<?php echo e(route('products')); ?>" class="hover:text-white transition-colors">Produk</a></li>
                    <li><a href="<?php echo e(route('portfolio')); ?>" class="hover:text-white transition-colors">Portfolio</a></li>
                    <li><a href="<?php echo e(route('blog')); ?>" class="hover:text-white transition-colors">Blog</a></li>
                    <li><a href="<?php echo e(route('kalkulator')); ?>" class="hover:text-white transition-colors">Kalkulator Harga</a></li>
                </ul>
            </div>

            <!-- Social -->
            <div>
                <h4 class="text-white font-semibold mb-4">Ikuti Kami</h4>
                <div class="flex flex-col gap-2 text-sm">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->instagram ?? null): ?>
                    <a href="<?php echo e($setting->instagram); ?>" target="_blank" class="hover:text-white transition-colors flex items-center gap-2">📷 Instagram</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->facebook ?? null): ?>
                    <a href="<?php echo e($setting->facebook); ?>" target="_blank" class="hover:text-white transition-colors flex items-center gap-2">👍 Facebook</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->youtube ?? null): ?>
                    <a href="<?php echo e($setting->youtube); ?>" target="_blank" class="hover:text-white transition-colors flex items-center gap-2">📺 YouTube</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->tiktok ?? null): ?>
                    <a href="<?php echo e($setting->tiktok); ?>" target="_blank" class="hover:text-white transition-colors flex items-center gap-2">🎵 TikTok</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center justify-between pt-8 text-sm text-gray-500">
            <p>&copy; <?php echo e(date('Y')); ?> <?php echo e($setting->company_name ?? 'Kitchen Set Indonesia'); ?>. All rights reserved.</p>
            <a href="/admin" class="hover:text-gray-300 mt-2 md:mt-0 transition-colors">Admin Panel</a>
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
<a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>"
   target="_blank"
   class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
        <path d="M11.5 2C6.253 2 2 6.253 2 11.5c0 1.958.577 3.779 1.565 5.31L2 22l5.35-1.541A9.449 9.449 0 0 0 11.5 21C16.747 21 21 16.747 21 11.5S16.747 2 11.5 2zm0 17.13a7.605 7.605 0 0 1-3.876-1.063l-.278-.165-2.886.832.78-2.814-.18-.289A7.572 7.572 0 0 1 3.87 11.5c0-4.21 3.42-7.63 7.63-7.63 4.211 0 7.631 3.42 7.631 7.63 0 4.21-3.42 7.63-7.631 7.63z"/>
    </svg>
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