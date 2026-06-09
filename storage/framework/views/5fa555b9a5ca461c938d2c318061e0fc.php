<?php $__env->startSection('title', ($setting->company_name ?? 'Kitchen Set') . ' - Kitchen Set Custom Berkualitas'); ?>

<?php $__env->startSection('content'); ?>

<!-- HERO SECTION -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heroes->isNotEmpty()): ?>
<section class="relative min-h-screen flex items-center overflow-hidden" x-data="heroSlider()">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $hero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="absolute inset-0 transition-opacity duration-1000" :class="current === <?php echo e($i); ?> ? 'opacity-100' : 'opacity-0'">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hero->background_image): ?>
            <img src="<?php echo e(asset('storage/' . $hero->background_image)); ?>" alt="<?php echo e($hero->title); ?>" class="w-full h-full object-cover">
        <?php else: ?>
            <div class="w-full h-full gradient-maroon"></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="absolute inset-0 bg-black/55"></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $hero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div x-show="current === <?php echo e($i); ?>" x-transition:enter="transition duration-700" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0">
            <span class="inline-block bg-maroon-900/80 text-white text-xs font-semibold px-4 py-1.5 rounded-full mb-6 tracking-wider uppercase">Kitchen Set Custom</span>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white leading-tight mb-6 max-w-3xl"><?php echo e($hero->title); ?></h1>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hero->subtitle): ?>
            <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl"><?php echo e($hero->subtitle); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="flex flex-wrap gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hero->cta_text): ?>
                <a href="<?php echo e($hero->cta_url ?? route('kalkulator')); ?>"
                   class="gradient-maroon text-white font-bold px-8 py-4 rounded-full text-lg hover:opacity-90 transition-all hover:scale-105 inline-flex items-center gap-2 shadow-lg">
                    <?php echo e($hero->cta_text); ?>

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <a href="<?php echo e(route('portfolio')); ?>"
                   class="bg-white/10 backdrop-blur-sm text-white border border-white/30 font-bold px-8 py-4 rounded-full text-lg hover:bg-white/20 transition-all inline-flex items-center gap-2">
                    Lihat Portfolio
                </a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heroes->count() > 1): ?>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-2 z-10">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $hero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button @click="current = <?php echo e($i); ?>" class="w-3 h-3 rounded-full transition-all" :class="current === <?php echo e($i); ?> ? 'bg-white scale-125' : 'bg-white/50'"></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <script>
        function heroSlider() {
            return {
                current: 0,
                total: <?php echo e($heroes->count()); ?>,
                init() {
                    if (this.total > 1) {
                        setInterval(() => { this.current = (this.current + 1) % this.total; }, 5000);
                    }
                }
            }
        }
    </script>
</section>
<?php else: ?>
<section class="relative min-h-screen flex items-center gradient-maroon">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative max-w-7xl mx-auto px-4 text-center py-24">
        <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6">Kitchen Set Custom<br>Impian Anda</h1>
        <p class="text-xl text-gray-200 mb-10 max-w-2xl mx-auto">Kami menghadirkan kitchen set custom berkualitas tinggi sesuai kebutuhan dan selera Anda</p>
        <a href="<?php echo e(route('kalkulator')); ?>" class="bg-white text-maroon-900 font-bold px-8 py-4 rounded-full text-lg hover:bg-gray-100 transition-all inline-flex items-center gap-2">
            Hitung Estimasi Harga
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- KEUNGGULAN -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($advantages->isNotEmpty()): ?>
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <span class="text-maroon-900 font-semibold text-sm uppercase tracking-widest">Mengapa Memilih Kami</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Keunggulan Kami</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-<?php echo e(min($advantages->count(), 4)); ?> gap-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $advantages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                <div class="w-14 h-14 gradient-maroon rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2"><?php echo e($adv->title); ?></h3>
                <p class="text-gray-600 text-sm leading-relaxed"><?php echo e($adv->description); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- TENTANG KAMI -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($about): ?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($about->image): ?>
            <div data-aos="fade-right">
                <div class="relative">
                    <img src="<?php echo e(asset('storage/' . $about->image)); ?>" alt="<?php echo e($about->title); ?>" class="rounded-3xl w-full h-96 object-cover shadow-xl">
                    <div class="absolute -bottom-6 -right-6 w-48 h-48 gradient-maroon rounded-3xl -z-10"></div>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div data-aos="fade-left">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-widest">Tentang Kami</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3 mb-6"><?php echo e($about->title); ?></h2>
                <div class="text-gray-600 leading-relaxed prose max-w-none"><?php echo $about->description; ?></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($about->vision): ?>
                <div class="mt-6 p-5 bg-maroon-50 rounded-2xl border-l-4 border-maroon-900">
                    <h4 class="font-bold text-maroon-900 mb-1">Visi</h4>
                    <p class="text-gray-700 text-sm"><?php echo e($about->vision); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- PRODUK -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->isNotEmpty()): ?>
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-14">
            <div data-aos="fade-up">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-widest">Katalog Kami</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Produk Kitchen Set</h2>
            </div>
            <a href="<?php echo e(route('products')); ?>" class="hidden md:inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all">
                Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('product.detail', $product->slug)); ?>" class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                <div class="overflow-hidden h-56 bg-gray-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->thumbnail): ?>
                        <img src="<?php echo e(asset('storage/' . $product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <div class="w-full h-full gradient-maroon flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="p-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->category): ?>
                    <span class="text-xs font-semibold text-maroon-900 bg-maroon-50 px-3 py-1 rounded-full"><?php echo e($product->category); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <h3 class="font-bold text-gray-900 text-lg mt-3 mb-2"><?php echo e($product->name); ?></h3>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->description): ?>
                    <p class="text-gray-500 text-sm line-clamp-2"><?php echo strip_tags($product->description); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- PORTFOLIO -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolios->isNotEmpty()): ?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-14">
            <div data-aos="fade-up">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-widest">Hasil Terbaik Kami</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Portfolio Terkini</h2>
            </div>
            <a href="<?php echo e(route('portfolio')); ?>" class="hidden md:inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all">
                Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $portfolios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $portfolio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('portfolio.detail', $portfolio->slug)); ?>" class="group relative rounded-2xl overflow-hidden h-72 block" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->thumbnail): ?>
                    <img src="<?php echo e(asset('storage/' . $portfolio->thumbnail)); ?>" alt="<?php echo e($portfolio->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <?php else: ?>
                    <div class="w-full h-full gradient-maroon"></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute bottom-0 left-0 right-0 p-5 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all">
                    <h3 class="text-white font-bold text-lg"><?php echo e($portfolio->name); ?></h3>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->location): ?>
                    <p class="text-gray-300 text-sm"><?php echo e($portfolio->location); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- CTA KALKULATOR -->
<section class="py-20 gradient-maroon relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon fill="white" points="0,100 100,0 100,100"/></svg>
    </div>
    <div class="relative max-w-4xl mx-auto text-center px-4" data-aos="zoom-in">
        <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6">Berapa Budget Kitchen Set Anda?</h2>
        <p class="text-lg text-red-100 mb-10">Gunakan kalkulator estimasi kami — masukkan ukuran, pilih bahan dan desain, dapatkan estimasi harga instan!</p>
        <a href="<?php echo e(route('kalkulator')); ?>" class="bg-white text-maroon-900 font-extrabold px-10 py-5 rounded-2xl text-xl hover:bg-gray-100 transition-all inline-flex items-center gap-3 shadow-xl hover:scale-105">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3M16 3l3 3m0 0l-9 9H7v-3l9-9z"/></svg>
            Hitung Sekarang — GRATIS
        </a>
    </div>
</section>

<!-- BLOG -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($posts->isNotEmpty()): ?>
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-14">
            <div data-aos="fade-up">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-widest">Tips & Inspirasi</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Artikel Terbaru</h2>
            </div>
            <a href="<?php echo e(route('blog')); ?>" class="hidden md:inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all">
                Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('blog.detail', $post->slug)); ?>" class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->thumbnail): ?>
                <div class="h-48 overflow-hidden">
                    <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="p-6">
                    <p class="text-maroon-900 text-xs font-semibold mb-2"><?php echo e($post->published_at?->format('d M Y')); ?></p>
                    <h3 class="font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-maroon-900 transition-colors"><?php echo e($post->title); ?></h3>
                    <p class="text-gray-500 text-sm line-clamp-3"><?php echo strip_tags($post->content); ?></p>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\kitchenset-cms\resources\views/frontend/home.blade.php ENDPATH**/ ?>