<?php $__env->startSection('title', 'Kalkulator Kitchen Set - ' . ($setting->company_name ?? 'Kitchen Set Indonesia')); ?>

<?php $__env->startSection('content'); ?>

<!-- HERO -->
<div class="gradient-maroon py-16">
    <div class="max-w-4xl mx-auto text-center px-4">
        <span class="text-red-200 text-sm font-semibold uppercase tracking-widest">Estimasi Instan</span>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mt-3 mb-4">Kalkulator Kitchen Set</h1>
        <p class="text-red-100 text-lg">Hitung estimasi harga kitchen set sesuai kebutuhan Anda</p>
    </div>
</div>

<!-- KALKULATOR -->
<section class="py-16 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data="kalkulator()">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

            <!-- FORM -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-xl font-bold text-gray-900 mb-8 flex items-center gap-3">
                    <span class="w-8 h-8 gradient-maroon rounded-lg flex items-center justify-center text-white text-sm font-bold">1</span>
                    Isi Data Anda
                </h2>

                <form @submit.prevent="calculate" class="space-y-6">
                    <!-- Ukuran -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">1. Ukuran Kitchen Set</label>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Panjang (cm)</label>
                                <input type="number" x-model="form.length_cm" min="10" step="1" placeholder="300"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-lg font-bold text-gray-900 focus:ring-2 focus:ring-maroon-900 focus:border-maroon-900 outline-none transition-all"
                                    required>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Lebar (cm)</label>
                                <input type="number" x-model="form.width_cm" min="10" step="1" placeholder="60"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-lg font-bold text-gray-900 focus:ring-2 focus:ring-maroon-900 focus:border-maroon-900 outline-none transition-all"
                                    required>
                            </div>
                        </div>
                    </div>

                    <!-- Bahan -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">2. Pilihan Bahan</label>
                        <div class="space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $material): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center justify-between p-4 border-2 rounded-xl cursor-pointer transition-all"
                                   :class="form.material_id == '<?php echo e($material->id); ?>' ? 'border-maroon-900 bg-maroon-50' : 'border-gray-200 hover:border-gray-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" x-model="form.material_id" value="<?php echo e($material->id); ?>" class="hidden" required>
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="form.material_id == '<?php echo e($material->id); ?>' ? 'border-maroon-900 bg-maroon-900' : 'border-gray-300'">
                                        <div class="w-2 h-2 bg-white rounded-full" x-show="form.material_id == '<?php echo e($material->id); ?>'"></div>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-gray-900"><?php echo e($material->name); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($material->description): ?>
                                        <p class="text-xs text-gray-500"><?php echo e(Str::limit($material->description, 50)); ?></p>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                                <span class="font-bold text-maroon-900 text-sm">Rp <?php echo e(number_format($material->price_per_m2, 0, ',', '.')); ?>/m²</span>
                            </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Desain -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">3. Pilihan Desain / Motif</label>
                        <div class="space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $designs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $design): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center justify-between p-4 border-2 rounded-xl cursor-pointer transition-all"
                                   :class="form.design_id == '<?php echo e($design->id); ?>' ? 'border-maroon-900 bg-maroon-50' : 'border-gray-200 hover:border-gray-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" x-model="form.design_id" value="<?php echo e($design->id); ?>" class="hidden" required>
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                                         :class="form.design_id == '<?php echo e($design->id); ?>' ? 'border-maroon-900 bg-maroon-900' : 'border-gray-300'">
                                        <div class="w-2 h-2 bg-white rounded-full" x-show="form.design_id == '<?php echo e($design->id); ?>'"></div>
                                    </div>
                                    <span class="font-semibold text-gray-900"><?php echo e($design->name); ?></span>
                                </div>
                                <span class="font-bold text-sm <?php echo e($design->markup_percentage > 0 ? 'text-orange-600' : 'text-gray-500'); ?>">
                                    <?php echo e($design->markup_percentage > 0 ? '+' . $design->markup_percentage . '%' : 'Standar'); ?>

                                </span>
                            </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Identitas (Opsional) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">4. Identitas (Opsional)</label>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" x-model="form.name" placeholder="Nama Anda"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-maroon-900 focus:border-maroon-900 outline-none transition-all">
                            <input type="tel" x-model="form.phone" placeholder="No. WhatsApp"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-maroon-900 focus:border-maroon-900 outline-none transition-all">
                        </div>
                    </div>

                    <button type="submit"
                        :disabled="loading"
                        class="w-full gradient-maroon text-white font-bold py-4 rounded-2xl text-lg hover:opacity-90 transition-all disabled:opacity-60 flex items-center justify-center gap-3">
                        <span x-show="!loading">Hitung Estimasi Harga</span>
                        <span x-show="loading" class="flex items-center gap-2">
                            <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Menghitung...
                        </span>
                    </button>
                </form>
            </div>

            <!-- HASIL -->
            <div>
                <!-- Placeholder -->
                <div x-show="!result" class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 h-full flex flex-col items-center justify-center text-center">
                    <div class="w-24 h-24 gradient-maroon rounded-full flex items-center justify-center mb-6 opacity-20">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3M16 3l3 3m0 0l-9 9H7v-3l9-9z"/></svg>
                    </div>
                    <h3 class="text-gray-400 font-semibold text-lg">Hasil Estimasi</h3>
                    <p class="text-gray-300 text-sm mt-2">Isi form di sebelah kiri, lalu klik "Hitung Estimasi Harga"</p>
                </div>

                <!-- Hasil Kalkulasi -->
                <div x-show="result" x-transition class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-8 h-8 gradient-maroon rounded-lg flex items-center justify-center text-white text-sm font-bold">2</span>
                        Hasil Perhitungan
                    </h2>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500 text-sm">Luas Area</span>
                            <span class="font-semibold text-gray-900" x-text="result ? result.area + ' m²' : '-'"></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500 text-sm">Bahan</span>
                            <span class="font-semibold text-gray-900" x-text="result ? result.material_name : '-'"></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500 text-sm">Harga Bahan</span>
                            <span class="font-semibold text-gray-900" x-text="result ? 'Rp ' + formatNumber(result.base_price) : '-'"></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500 text-sm">Desain</span>
                            <span class="font-semibold text-gray-900" x-text="result ? result.design_name : '-'"></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500 text-sm" x-text="result ? 'Tambahan Desain (' + result.design_markup_pct + '%)' : 'Tambahan Desain'"></span>
                            <span class="font-semibold text-orange-600" x-text="result ? 'Rp ' + formatNumber(result.design_markup) : '-'"></span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="gradient-maroon rounded-2xl p-6 text-center mb-6">
                        <p class="text-red-100 text-sm font-medium mb-2">ESTIMASI HARGA</p>
                        <p class="text-white font-extrabold text-4xl" x-text="result ? 'Rp ' + formatNumber(result.total_price) : 'Rp 0'"></p>
                        <p class="text-red-200 text-xs mt-2">*Estimasi kasar, harga aktual dapat berbeda</p>
                    </div>

                    <!-- WhatsApp Button -->
                    <a :href="result ? result.wa_url : '#'" target="_blank"
                       class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-2xl text-lg transition-all flex items-center justify-center gap-3 hover:scale-105">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M11.5 2C6.253 2 2 6.253 2 11.5c0 1.958.577 3.779 1.565 5.31L2 22l5.35-1.541A9.449 9.449 0 0 0 11.5 21C16.747 21 21 16.747 21 11.5S16.747 2 11.5 2zm0 17.13a7.605 7.605 0 0 1-3.876-1.063l-.278-.165-2.886.832.78-2.814-.18-.289A7.572 7.572 0 0 1 3.87 11.5c0-4.21 3.42-7.63 7.63-7.63 4.211 0 7.631 3.42 7.631 7.63 0 4.21-3.42 7.63-7.631 7.63z"/>
                        </svg>
                        Konsultasikan Sekarang via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->startPush('scripts'); ?>
<script>
function kalkulator() {
    return {
        form: {
            length_cm: '',
            width_cm: '',
            material_id: '',
            design_id: '',
            name: '',
            phone: '',
        },
        loading: false,
        result: null,
        async calculate() {
            if (!this.form.material_id || !this.form.design_id) {
                alert('Silakan pilih bahan dan desain terlebih dahulu.');
                return;
            }
            this.loading = true;
            try {
                const response = await fetch('<?php echo e(route("kalkulator.calculate")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await response.json();
                if (data.success) {
                    this.result = data;
                }
            } catch (e) {
                alert('Terjadi kesalahan. Coba lagi.');
            } finally {
                this.loading = false;
            }
        },
        formatNumber(num) {
            return Math.round(num).toLocaleString('id-ID');
        }
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\kitchenset-cms\resources\views/frontend/kalkulator.blade.php ENDPATH**/ ?>