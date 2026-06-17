<?php $__env->startSection('title', $portfolio->name . ' - Portfolio'); ?>
<?php $__env->startSection('content'); ?>

<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto px-4">
        <a href="<?php echo e(route('portfolio')); ?>" class="text-red-200 hover:text-white text-sm flex items-center gap-2 mb-4 transition-colors">
            ← Kembali ke Portfolio
        </a>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white"><?php echo e($portfolio->name); ?></h1>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->location): ?>
        <p class="text-red-100 mt-2">📍 <?php echo e($portfolio->location); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->thumbnail): ?>
                <img src="<?php echo e(asset('storage/' . $portfolio->thumbnail)); ?>" alt="<?php echo e($portfolio->name); ?>" class="w-full rounded-2xl mb-6 object-cover h-80">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->images->isNotEmpty()): ?>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $portfolio->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e(asset('storage/' . $img->image)); ?>" alt="<?php echo e($img->caption ?? $portfolio->name); ?>" class="rounded-xl w-full h-48 object-cover hover:scale-105 transition-transform cursor-pointer">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->description): ?>
                <div class="prose max-w-none text-gray-600"><?php echo $portfolio->description; ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div>
                <div class="bg-gray-50 rounded-2xl p-6 mb-6">
                    <h3 class="font-bold text-gray-900 mb-4">Info Project</h3>
                    <dl class="space-y-3 text-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->category): ?>
                        <div><dt class="text-gray-500">Kategori</dt><dd class="font-semibold text-gray-900"><?php echo e($portfolio->category); ?></dd></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->location): ?>
                        <div><dt class="text-gray-500">Lokasi</dt><dd class="font-semibold text-gray-900"><?php echo e($portfolio->location); ?></dd></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($portfolio->completed_at): ?>
                        <div><dt class="text-gray-500">Selesai</dt><dd class="font-semibold text-gray-900"><?php echo e($portfolio->completed_at->format('M Y')); ?></dd></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dl>
                </div>
                <a href="<?php echo e(route('kalkulator')); ?>" class="gradient-maroon text-white font-bold py-4 px-6 rounded-2xl block text-center hover:opacity-90 transition-all mb-4">
                    Hitung Estimasi Harga
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
                <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>?text=<?php echo e(urlencode('Halo, saya tertarik dengan project ' . $portfolio->name . '. Bisakah saya mendapat informasi lebih lanjut?')); ?>"
                   target="_blank"
                   class="bg-green-500 text-white font-bold py-4 px-6 rounded-2xl block text-center hover:bg-green-600 transition-all">
                    Konsultasi via WhatsApp
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\kitchenset-cms\resources\views/frontend/portfolio-detail.blade.php ENDPATH**/ ?>