<?php $__env->startSection('title', ($setting->company_name ?? 'Kitchen Set') . ' - Kitchen Set Custom Berkualitas'); ?>

<?php $__env->startSection('content'); ?>

<!-- HERO SECTION -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heroes->isNotEmpty()): ?>
<section class="relative min-h-screen flex items-center overflow-hidden -mt-16 lg:-mt-20" x-data="heroSlider()">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $hero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="absolute inset-0 transition-opacity duration-1000" :class="current === <?php echo e($i); ?> ? 'opacity-100' : 'opacity-0'">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hero->background_image): ?>
            <img src="<?php echo e(asset('storage/' . $hero->background_image)); ?>" alt="<?php echo e($hero->title); ?>" class="w-full h-full object-cover">
        <?php else: ?>
            <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=1920&q=80" alt="Kitchen Interior" class="w-full h-full object-cover">
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-black/30"></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Floating decorative shapes -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="animate-float absolute top-20 left-[10%] w-64 h-64 rounded-full bg-white/5 blur-3xl"></div>
        <div class="animate-float-delayed absolute bottom-40 right-[5%] w-80 h-80 rounded-full bg-maroon-400/10 blur-3xl"></div>
        <div class="animate-pulse-soft absolute top-1/3 right-[20%] w-32 h-32 rounded-full bg-white/5 blur-2xl"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $hero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div x-show="current === <?php echo e($i); ?>" x-transition:enter="transition duration-700" x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="flex items-center gap-2 mb-6">
                <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white text-xs font-semibold px-4 py-1.5 rounded-full tracking-wider uppercase border border-white/10">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Kitchen Set Custom
                </span>
            </div>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white leading-tight mb-6 max-w-3xl tracking-tight"><?php echo e($hero->title); ?></h1>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hero->subtitle): ?>
            <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl leading-relaxed"><?php echo e($hero->subtitle); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="flex flex-wrap gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hero->cta_text): ?>
                <a href="<?php echo e($hero->cta_url ?? route('kalkulator')); ?>"
                   class="gradient-maroon text-white font-bold px-8 py-4 rounded-full text-lg hover:opacity-90 transition-all hover:scale-105 inline-flex items-center gap-2 shadow-lg shadow-maroon-900/30 group">
                    <?php echo e($hero->cta_text); ?>

                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <a href="<?php echo e(route('portfolio')); ?>"
                   class="bg-white/10 backdrop-blur-sm text-white border border-white/30 font-bold px-8 py-4 rounded-full text-lg hover:bg-white/20 transition-all inline-flex items-center gap-2 group">
                    Lihat Portfolio
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($heroes->count() > 1): ?>
    <div class="absolute bottom-32 left-1/2 -translate-x-1/2 flex gap-3 z-10">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heroes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $hero): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button @click="current = <?php echo e($i); ?>" class="transition-all duration-300 rounded-full" :class="current === <?php echo e($i); ?> ? 'w-8 h-2.5 bg-white' : 'w-2.5 h-2.5 bg-white/40 hover:bg-white/60'"></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex flex-col items-center gap-2 text-white/60">
        <span class="text-xs font-medium tracking-widest uppercase">Scroll</span>
        <svg class="w-5 h-5 animate-scroll" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>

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
<section class="relative min-h-screen flex items-center overflow-hidden -mt-16 lg:-mt-20">
    <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=1920&q=80" alt="Kitchen Interior" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-black/30"></div>
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="animate-float absolute top-20 left-[10%] w-64 h-64 rounded-full bg-white/5 blur-3xl"></div>
        <div class="animate-float-delayed absolute bottom-40 right-[5%] w-80 h-80 rounded-full bg-maroon-400/10 blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 text-center py-24">
        <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white text-xs font-semibold px-4 py-1.5 rounded-full tracking-wider uppercase border border-white/10 mb-6">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
            Kitchen Set Custom
        </span>
        <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight tracking-tight">Kitchen Set Custom<br>Impian Anda</h1>
        <p class="text-xl text-gray-200 mb-10 max-w-2xl mx-auto">Kami menghadirkan kitchen set custom berkualitas tinggi sesuai kebutuhan dan selera Anda</p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="<?php echo e(route('kalkulator')); ?>" class="gradient-maroon text-white font-bold px-8 py-4 rounded-full text-lg hover:opacity-90 transition-all hover:scale-105 inline-flex items-center gap-2 shadow-lg shadow-maroon-900/30 group">
                Hitung Estimasi Harga
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="<?php echo e(route('portfolio')); ?>" class="bg-white/10 backdrop-blur-sm text-white border border-white/30 font-bold px-8 py-4 rounded-full text-lg hover:bg-white/20 transition-all inline-flex items-center gap-2 group">
                Lihat Portfolio
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex flex-col items-center gap-2 text-white/60">
        <span class="text-xs font-medium tracking-widest uppercase">Scroll</span>
        <svg class="w-5 h-5 animate-scroll" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- STATS COUNTER -->
<section class="relative py-16 gradient-maroon overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-60 h-60 rounded-full bg-white/5 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 rounded-full bg-white/5 blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8" id="stats-section">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="stat-item text-center" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center border border-white/10">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($stat['icon'] === 'cube'): ?>
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <?php elseif($stat['icon'] === 'heart'): ?>
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <?php elseif($stat['icon'] === 'clock'): ?>
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?php elseif($stat['icon'] === 'users'): ?>
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="flex items-baseline justify-center gap-1 mb-1">
                    <span class="text-4xl md:text-5xl font-extrabold text-white stat-counter" data-target="<?php echo e($stat['value']); ?>">0</span>
                    <span class="text-2xl md:text-3xl font-bold text-maroon-200"><?php echo e($stat['suffix']); ?></span>
                </div>
                <p class="text-sm text-white/70 font-medium"><?php echo e($stat['label']); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($advantages->isNotEmpty()): ?>
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Mengapa Memilih Kami</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3">Keunggulan Kami</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto">Kami berkomitmen memberikan yang terbaik untuk setiap proyek kitchen set Anda</p>
        </div>
        <?php
            $advIcons = ['design', 'quality', 'fast', 'custom', 'support', 'price'];
        ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $advantages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $iconIdx = ($loop->index < 6) ? $advIcons[$loop->index] : 'design'; ?>
            <div class="group bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 relative overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 80); ?>">
                <div class="absolute inset-0 bg-gradient-to-br from-maroon-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="relative">
                    <div class="w-14 h-14 gradient-maroon rounded-2xl flex items-center justify-center mb-5 shadow-lg shadow-maroon-900/20 group-hover:scale-110 transition-transform duration-300">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($iconIdx === 'design'): ?>
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                        <?php elseif($iconIdx === 'quality'): ?>
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <?php elseif($iconIdx === 'fast'): ?>
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <?php elseif($iconIdx === 'custom'): ?>
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                        <?php elseif($iconIdx === 'support'): ?>
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/></svg>
                        <?php else: ?>
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2 group-hover:text-maroon-900 transition-colors"><?php echo e($adv->title); ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?php echo e($adv->description); ?></p>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-1 gradient-maroon scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- PROSES / ALUR KERJA -->
<section class="py-20 lg:py-28 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Cara Kami Bekerja</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3">Alur Kerja Professional</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto">Proses sistematis dari konsultasi hingga kitchen set impian Anda terwujud</p>
        </div>
        <?php
            $steps = [
                ['num' => '01', 'title' => 'Konsultasi', 'desc' => 'Diskusikan kebutuhan, ukuran, dan preferensi desain Anda bersama tim ahli kami secara gratis.', 'color' => 'from-maroon-900 to-maroon-700'],
                ['num' => '02', 'title' => 'Desain', 'desc' => 'Tim desainer kami membuatkan 3D visualisasi kitchen set impian Anda dengan detail yang presisi.', 'color' => 'from-maroon-700 to-maroon-500'],
                ['num' => '03', 'title' => 'Produksi', 'desc' => 'Proses produksi menggunakan material berkualitas tinggi dengan pengawasan ketat di setiap tahap.', 'color' => 'from-maroon-500 to-maroon-400'],
                ['num' => '04', 'title' => 'Pemasangan', 'desc' => 'Tim profesional kami memasang dengan rapih dan tepat waktu, memastikan hasil akhir yang sempurna.', 'color' => 'from-maroon-400 to-maroon-300'],
            ];
        ?>
        <div class="relative">
            <!-- Desktop: horizontal line -->
            <div class="hidden lg:block absolute top-24 left-[12%] right-[12%] h-0.5 bg-gray-200">
                <div class="absolute inset-0 gradient-maroon origin-left" style="width: 0;"></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-6 relative">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="step-card text-center relative" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 150); ?>">
                    <!-- Mobile: vertical connector -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->last): ?>
                    <div class="lg:hidden absolute left-8 top-20 bottom-0 w-0.5 bg-gray-200"></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="relative inline-flex mb-6">
                        <div class="step-number w-16 h-16 gradient-maroon rounded-2xl flex items-center justify-center shadow-lg shadow-maroon-900/20 z-10">
                            <span class="text-white font-bold text-lg"><?php echo e($step['num']); ?></span>
                        </div>
                    </div>
                    <h3 class="font-bold text-gray-900 text-xl mb-3"><?php echo e($step['title']); ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xs mx-auto"><?php echo e($step['desc']); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG KAMI -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($about): ?>
<section class="py-20 lg:py-28 bg-gray-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div data-aos="fade-right" class="relative">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($about->image): ?>
                <div class="relative">
                    <img src="<?php echo e(asset('storage/' . $about->image)); ?>" alt="<?php echo e($about->title); ?>" class="rounded-3xl w-full h-[28rem] object-cover shadow-xl">
                    <div class="absolute -bottom-6 -right-6 w-48 h-48 gradient-maroon rounded-3xl -z-10 opacity-80"></div>
                </div>
                <?php else: ?>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=800&q=80" alt="Tentang Kami" class="rounded-3xl w-full h-[28rem] object-cover shadow-xl">
                    <div class="absolute -bottom-6 -right-6 w-48 h-48 gradient-maroon rounded-3xl -z-10 opacity-80"></div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <!-- Decorative badge -->
                <div class="absolute -top-4 -left-4 bg-white rounded-2xl px-5 py-3 shadow-lg">
                    <p class="text-maroon-900 font-bold text-2xl"><?php echo e($products->count()); ?>+</p>
                    <p class="text-gray-500 text-xs font-medium">Produk Tersedia</p>
                </div>
            </div>
            <div data-aos="fade-left">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Tentang Kami</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3 mb-6"><?php echo e($about->title); ?></h2>
                <div class="text-gray-600 leading-relaxed prose max-w-none"><?php echo $about->description; ?></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($about->vision): ?>
                <div class="mt-8 p-6 bg-white rounded-2xl border-l-4 border-maroon-900 shadow-sm relative">
                    <svg class="absolute -top-3 -left-3 w-8 h-8 text-maroon-100" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z"/></svg>
                    <div class="ml-4">
                        <h4 class="font-bold text-maroon-900 mb-1">Visi Kami</h4>
                        <p class="text-gray-600 text-sm"><?php echo e($about->vision); ?></p>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- PRODUK -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->isNotEmpty()): ?>
<?php
    $categories = $products->pluck('category')->unique()->filter()->values();
?>
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div data-aos="fade-up">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Katalog Kami</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3">Produk Kitchen Set</h2>
            </div>
            <a href="<?php echo e(route('products')); ?>" class="hidden md:inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all group">
                Lihat Semua
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div x-data="{ activeFilter: 'all' }">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty()): ?>
        <div class="flex flex-wrap gap-2 mb-10" data-aos="fade-up">
            <button @click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'active' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="filter-tab px-5 py-2 rounded-full text-sm font-medium">Semua</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button @click="activeFilter = '<?php echo e($cat); ?>'" :class="activeFilter === '<?php echo e($cat); ?>' ? 'active' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="filter-tab px-5 py-2 rounded-full text-sm font-medium"><?php echo e($cat); ?></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('product.detail', $product->slug)); ?>"
               class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-300"
               data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 80); ?>"
               x-show="activeFilter === 'all' || activeFilter === '<?php echo e($product->category); ?>'"
               x-transition:enter="transition duration-300">
                <div class="overflow-hidden h-64 bg-gray-100 relative">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->thumbnail): ?>
                        <img src="<?php echo e(asset('storage/' . $product->thumbnail)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&h=400&fit=crop" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                        <span class="inline-block bg-white/90 backdrop-blur-sm text-gray-800 text-xs font-semibold px-4 py-2 rounded-full">Lihat Detail</span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->category): ?>
                    <span class="absolute top-4 left-4 text-xs font-semibold text-white bg-maroon-900/90 backdrop-blur-sm px-3 py-1.5 rounded-full"><?php echo e($product->category); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-gray-900 text-lg mb-2 group-hover:text-maroon-900 transition-colors"><?php echo e($product->name); ?></h3>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->description): ?>
                    <p class="text-gray-500 text-sm line-clamp-2"><?php echo strip_tags($product->description); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-xs text-gray-400">Klik untuk detail</span>
                        <svg class="w-4 h-4 text-maroon-900 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        </div>

        <div class="text-center mt-12 md:hidden" data-aos="fade-up">
            <a href="<?php echo e(route('products')); ?>" class="inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all group border border-maroon-900/20 rounded-full px-6 py-3 hover:bg-maroon-50">
                Lihat Semua Produk
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- PORTFOLIO -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolios->isNotEmpty()): ?>
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div data-aos="fade-up">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Hasil Terbaik Kami</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3">Portfolio Terkini</h2>
            </div>
            <a href="<?php echo e(route('portfolio')); ?>" class="hidden md:inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all group">
                Lihat Semua
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $portfolios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $portfolio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $spanClass = ($i === 0) ? 'sm:col-span-2 sm:row-span-2 h-72 sm:h-full' : 'h-64';
            ?>
            <a href="<?php echo e(route('portfolio.detail', $portfolio->slug)); ?>"
               class="group relative rounded-2xl overflow-hidden block <?php echo e($spanClass); ?>"
               data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 80); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->thumbnail): ?>
                    <img src="<?php echo e(asset('storage/' . $portfolio->thumbnail)); ?>" alt="<?php echo e($portfolio->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <?php else: ?>
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=800&q=80" alt="<?php echo e($portfolio->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-70 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <h3 class="text-white font-bold text-xl mb-1"><?php echo e($portfolio->name); ?></h3>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->location): ?>
                    <div class="flex items-center gap-2 text-gray-300 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <?php echo e($portfolio->location); ?>

                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="text-center mt-12 md:hidden" data-aos="fade-up">
            <a href="<?php echo e(route('portfolio')); ?>" class="inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all group border border-maroon-900/20 rounded-full px-6 py-3 hover:bg-maroon-50">
                Lihat Semua Portfolio
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- TESTIMONIAL -->
<section class="py-20 lg:py-28 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Testimonial</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3">Apa Kata Klien Kami</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto">Kepercayaan dan kepuasan Anda adalah prioritas utama kami</p>
        </div>
        <div class="swiper testimonial-swiper !pb-12" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="swiper-slide">
                    <div class="testimonial-card bg-gray-50 rounded-3xl p-8 lg:p-10 h-full">
                        <div class="flex items-center gap-1 mb-5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($s = 0; $s < 5; $s++): ?>
                            <svg class="w-5 h-5 <?php echo e($s < $testi['rating'] ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-8 italic">"<?php echo e($testi['quote']); ?>"</p>
                        <div class="flex items-center gap-4">
                            <img src="<?php echo e($testi['avatar']); ?>" alt="<?php echo e($testi['name']); ?>" class="w-12 h-12 rounded-full object-cover">
                            <div>
                                <p class="font-bold text-gray-900 text-sm"><?php echo e($testi['name']); ?></p>
                                <p class="text-gray-500 text-xs"><?php echo e($testi['position']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="swiper-pagination !relative !mt-8"></div>
        </div>
    </div>
</section>

<!-- INSTAGRAM GALLERY -->
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Instagram</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3">Ikuti Kami di Instagram</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto">Dapatkan inspirasi kitchen set terbaru setiap hari</p>
        </div>
        <?php
            $galleryImages = [
                'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1556909172-54557c7e4fb7?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1600566752355-35792bedcfea?w=600&h=600&fit=crop',
                'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600&h=600&fit=crop',
            ];
        ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 lg:gap-3" data-aos="fade-up">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $galleryImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($setting->instagram ?? '#'); ?>" target="_blank" class="insta-item relative overflow-hidden rounded-xl aspect-square group">
                <img src="<?php echo e($img); ?>" alt="Instagram Interior Design" class="w-full h-full object-cover transition-transform duration-500" loading="lazy">
                <div class="insta-overlay absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 flex items-center justify-center">
                    <div class="flex items-center gap-4 text-white">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            <span class="text-sm font-semibold">124</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <span class="text-sm font-semibold">32</span>
                        </div>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="text-center mt-10" data-aos="fade-up">
            <a href="<?php echo e($setting->instagram ?? '#'); ?>" target="_blank" class="inline-flex items-center gap-3 gradient-maroon text-white font-semibold px-8 py-3.5 rounded-full hover:opacity-90 transition-all hover:scale-105 shadow-lg shadow-maroon-900/20">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg>
                Ikuti @ <?php echo e($setting->company_name ?? 'kitchenset'); ?>

            </a>
        </div>
    </div>
</section>

<!-- CTA KALKULATOR -->
<section class="py-20 lg:py-28 gradient-maroon relative overflow-hidden">
    <div class="cta-shape cta-shape-1"></div>
    <div class="cta-shape cta-shape-2"></div>
    <div class="cta-shape cta-shape-3"></div>
    <div class="absolute inset-0 opacity-5">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon fill="white" points="0,100 100,0 100,100"/></svg>
    </div>
    <div class="relative max-w-5xl mx-auto text-center px-4">
        <div data-aos="zoom-in">
            <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white text-xs font-semibold px-4 py-1.5 rounded-full tracking-wider uppercase border border-white/10 mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7H6a2 2 0 00-2 2v9a2 2 0 002 2h9a2 2 0 002-2v-3M16 3l3 3m0 0l-9 9H7v-3l9-9z"/></svg>
                Kalkulator Estimasi
            </span>
            <h2 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-white mb-6 leading-tight">Berapa Budget Kitchen Set Anda?</h2>
            <p class="text-lg text-red-100/80 mb-4 max-w-2xl mx-auto">Gunakan kalkulator estimasi kami — masukkan ukuran, pilih bahan dan desain, dapatkan estimasi harga instan!</p>
            <p class="text-sm text-white/50 mb-10">✨ Lebih dari 1.000+ klien telah menggunakan kalkulator kami</p>
            <a href="<?php echo e(route('kalkulator')); ?>" class="bg-white text-maroon-900 font-extrabold px-10 py-5 rounded-2xl text-xl hover:bg-gray-100 transition-all inline-flex items-center gap-3 shadow-2xl hover:scale-105 group">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7H6a2 2 0 00-2 2v9a2 2 0 002 2h9a2 2 0 002-2v-3M16 3l3 3m0 0l-9 9H7v-3l9-9z"/></svg>
                Hitung Sekarang — GRATIS
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- BLOG -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($posts->isNotEmpty()): ?>
<?php
    $categoryColors = ['bg-blue-500', 'bg-green-500', 'bg-purple-500', 'bg-orange-500', 'bg-teal-500', 'bg-pink-500'];
?>
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div data-aos="fade-up">
                <span class="text-maroon-900 font-semibold text-sm uppercase tracking-[0.2em]">Tips & Inspirasi</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mt-3">Artikel Terbaru</h2>
            </div>
            <a href="<?php echo e(route('blog')); ?>" class="hidden md:inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all group">
                Lihat Semua
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('blog.detail', $post->slug)); ?>" class="blog-card group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->thumbnail): ?>
                <div class="h-52 overflow-hidden relative">
                    <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <?php else: ?>
                <div class="h-52 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&h=400&fit=crop" alt="Blog" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-3 text-xs">
                        <span class="text-maroon-900 font-semibold"><?php echo e($post->published_at?->format('d M Y')); ?></span>
                        <span class="text-gray-300">•</span>
                        <span class="text-gray-400">3 min read</span>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-maroon-900 transition-colors text-lg"><?php echo e($post->title); ?></h3>
                    <p class="text-gray-500 text-sm line-clamp-3 leading-relaxed mb-4"><?php echo strip_tags($post->content); ?></p>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
                        <div class="w-8 h-8 rounded-full gradient-maroon flex items-center justify-center text-white text-xs font-bold">
                            <?php echo e(substr($post->author ?? $setting->company_name ?? 'K', 0, 1)); ?>

                        </div>
                        <span class="text-xs text-gray-500"><?php echo e($post->author ?? $setting->company_name ?? 'KitchenSet'); ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div class="text-center mt-12 md:hidden" data-aos="fade-up">
            <a href="<?php echo e(route('blog')); ?>" class="inline-flex items-center gap-2 text-maroon-900 font-semibold hover:gap-3 transition-all group border border-maroon-900/20 rounded-full px-6 py-3 hover:bg-maroon-50">
                Lihat Semua Artikel
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Stats counter animation
    document.addEventListener('DOMContentLoaded', function() {
        const statsSection = document.getElementById('stats-section');
        if (statsSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.disconnect();
                    }
                });
            }, { threshold: 0.3 });
            observer.observe(statsSection);
        }

        function animateCounters() {
            document.querySelectorAll('.stat-counter').forEach(el => {
                const target = parseInt(el.dataset.target);
                const duration = 2000;
                const steps = 60;
                const increment = target / steps;
                let current = 0;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    el.textContent = Math.floor(current);
                }, duration / steps);
            });
        }
    });

    // Testimonial Swiper
    new Swiper('.testimonial-swiper', {
        slidesPerView: 1,
        spaceBetween: 24,
        loop: true,
        autoplay: { delay: 4000, disableOnInteraction: false },
        pagination: { el: '.swiper-pagination', clickable: true },
        breakpoints: {
            640: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 }
        }
    });

    // Refresh AOS
    AOS.refresh();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\kitchenset-cms\resources\views/frontend/home.blade.php ENDPATH**/ ?>