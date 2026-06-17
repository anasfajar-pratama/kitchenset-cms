<?php $__env->startSection('title', $post->meta_title ?? $post->title); ?>
<?php $__env->startSection('content'); ?>

<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto px-4">
        <a href="<?php echo e(route('blog')); ?>" class="text-red-200 hover:text-white text-sm flex items-center gap-2 mb-4 transition-colors">
            ← Kembali ke Blog
        </a>
        <div class="flex items-center gap-3 mb-4 text-xs">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->category): ?>
            <span class="bg-white/20 text-white font-semibold px-3 py-1 rounded-full"><?php echo e($post->category->name); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <span class="text-red-200"><?php echo e($post->published_at?->format('d M Y')); ?> · <?php echo e($post->views); ?> views</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight"><?php echo e($post->title); ?></h1>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <article class="lg:col-span-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->thumbnail): ?>
                <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full rounded-2xl mb-8 object-cover h-72">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="prose prose-lg max-w-none text-gray-700 prose-headings:text-gray-900 prose-a:text-maroon-900">
                    <?php echo $post->content; ?>

                </div>
            </article>
            <aside>
                <!-- CTA Sidebar -->
                <div class="gradient-maroon rounded-2xl p-6 text-white mb-6">
                    <h3 class="font-bold text-xl mb-3">Butuh Kitchen Set?</h3>
                    <p class="text-red-100 text-sm mb-5">Hitung estimasi harga sekarang atau konsultasi langsung dengan tim kami.</p>
                    <a href="<?php echo e(route('kalkulator')); ?>" class="bg-white text-maroon-900 font-bold py-3 px-5 rounded-xl block text-center hover:bg-gray-100 transition-all mb-3">
                        Kalkulator Harga
                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting->whatsapp ?? null): ?>
                    <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $setting->whatsapp)); ?>" target="_blank"
                       class="bg-green-500 text-white font-bold py-3 px-5 rounded-xl block text-center hover:bg-green-600 transition-all">
                        Chat WhatsApp
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($related->isNotEmpty()): ?>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Artikel Lainnya</h4>
                    <div class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('blog.detail', $item->slug)); ?>" class="flex gap-4 group">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->thumbnail): ?>
                            <img src="<?php echo e(asset('storage/' . $item->thumbnail)); ?>" alt="<?php echo e($item->title); ?>" class="w-20 h-16 rounded-xl object-cover flex-shrink-0">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div>
                                <h5 class="font-semibold text-gray-900 text-sm line-clamp-2 group-hover:text-maroon-900 transition-colors"><?php echo e($item->title); ?></h5>
                                <p class="text-xs text-gray-400 mt-1"><?php echo e($item->published_at?->format('d M Y')); ?></p>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </aside>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\kitchenset-cms\resources\views/frontend/blog-detail.blade.php ENDPATH**/ ?>