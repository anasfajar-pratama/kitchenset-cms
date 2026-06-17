<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ExampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProducts();
        $this->seedPortfolios();
        $this->seedBlog();
    }

    private function seedProducts(): void
    {
        $products = [
            [
                'name' => 'Kitchen Set Modern Minimalis',
                'slug' => 'kitchen-set-modern-minimalis',
                'description' => '<p>Kitchen set dengan desain modern minimalis yang mengutamakan garis bersih dan fungsionalitas tinggi. Cocok untuk rumah tinggal dengan konsep open space. Menggunakan material MDF 18mm dengan finishing HPL Taco premium yang tahan gores dan mudah dibersihkan.</p><ul><li>Kabinet atas dan bawah dengan sistem soft-close</li><li>Handle aluminium powder coating</li><li>Top table granit polos 20mm</li><li>Backsplash keramik mozaik</li><li>Sink stainless steel undermount</li></ul><p>Tersedia dalam 15 pilihan warna HPL. Proses pengerjaan 21-30 hari kerja termasuk instalasi.</p>',
                'thumbnail' => 'products/kitchen-modern.jpg',
                'category' => 'Modern',
                'is_published' => true,
                'sort_order' => 1,
                'images' => [
                    ['image' => 'products/gallery/modern-1.jpg', 'caption' => 'Tampak depan kitchen set modern'],
                    ['image' => 'products/gallery/modern-2.jpg', 'caption' => 'Detail kabinet dan backsplash'],
                ],
            ],
            [
                'name' => 'Kitchen Set Scandinavian Classic',
                'slug' => 'kitchen-set-scandinavian-classic',
                'description' => '<p>Terinspirasi dari desain Skandinavia yang hangat dan natural. Kitchen set ini menggabungkan estetika kayu dengan sentuhan putih minimalis untuk menciptakan suasana dapur yang nyaman dan terang.</p><ul><li>Material blockboard 18mm dengan finishing veneer kayu oak</li><li>Warna dasar putih dengan aksen kayu alami</li><li>Top table kayu solid oak</li><li>Open shelving untuk dekorasi</li><li>Laci dengan soft-close mechanism</li></ul><p>Cocok untuk Anda yang menginginkan suasana dapur hangat ala negara Skandinavia. Tersedia dalam variasi ukuran sesuai kebutuhan.</p>',
                'thumbnail' => 'products/kitchen-scandinavian.jpg',
                'category' => 'Scandinavian',
                'is_published' => true,
                'sort_order' => 2,
                'images' => [
                    ['image' => 'products/gallery/scandi-1.jpg', 'caption' => 'Desain scandinavian dengan nuansa natural'],
                    ['image' => 'products/gallery/scandi-2.jpg', 'caption' => 'Detail open shelving dan pencahayaan'],
                ],
            ],
            [
                'name' => 'Kitchen Set Luxury Premium',
                'slug' => 'kitchen-set-luxury-premium',
                'description' => '<p>Kitchen set premium untuk hunian mewah dengan desain elegan dan material terbaik. Setiap detail dirancang untuk memberikan kesan eksklusif dan sophisticated.</p><ul><li>Material multiplek 18mm dengan finishing HPL import</li><li>Cat duco two-tone (glossy + matte)</li><li>Top table marmer asli 30mm</li><li>LED strip lighting otomatis</li><li>Pull-out pantry dan magic corner</li><li>Island table dengan breakfast bar</li></ul><p>Free konsultasi desain 3D dan survey lokasi. Pengerjaan oleh tim senior dengan pengalaman 10+ tahun.</p>',
                'thumbnail' => 'products/kitchen-cabinet.jpg',
                'category' => 'Luxury',
                'is_published' => true,
                'sort_order' => 3,
                'images' => [
                    ['image' => 'products/gallery/cabinet-1.jpg', 'caption' => 'Kitchen set luxury dengan island table'],
                    ['image' => 'products/gallery/cabinet-2.jpg', 'caption' => 'Detail finishing cat duco two-tone'],
                ],
            ],
        ];

        foreach ($products as $data) {
            $images = $data['images'] ?? [];
            unset($data['images']);

            $product = Product::firstOrCreate(['slug' => $data['slug']], $data);

            foreach ($images as $i => $img) {
                ProductImage::firstOrCreate([
                    'product_id' => $product->id,
                    'image' => $img['image'],
                ], [
                    'caption' => $img['caption'],
                    'sort_order' => $i + 1,
                ]);
            }
        }

        $this->command->info('3 produk berhasil dibuat.');
    }

    private function seedPortfolios(): void
    {
        $portfolios = [
            [
                'name' => 'Rumah Tinggal Minimalis - Jakarta Selatan',
                'slug' => 'rumah-tinggal-minimalis-jaksel',
                'description' => '<p>Proyek kitchen set untuk rumah tinggal minimalis seluas 45m² di kawasan Jakarta Selatan. Klien menginginkan desain yang simpel, fungsional, namun tetap estetik dengan budget yang efisien.</p><p>Kami merekomendasikan desain modern minimalis dengan material MDF finishing HPL putih doff dipadukan dengan aksen kayu pada bagian open shelving. Top table menggunakan granit polos abu-abu yang memberikan kesan bersih dan elegan.</p><p>Proyek selesai dalam 24 hari kerja termasuk instalasi. Klien sangat puas dengan hasil akhir yang rapi dan sesuai dengan desain 3D yang disepakati.</p>',
                'thumbnail' => 'portfolio/rumah-minimalis.jpg',
                'category' => 'Residensial',
                'location' => 'Jakarta Selatan',
                'completed_at' => '2025-11-15',
                'is_published' => true,
                'sort_order' => 1,
                'images' => [
                    ['image' => 'portfolio/gallery/rumah-minimalis-1.jpg', 'caption' => null],
                    ['image' => 'portfolio/gallery/rumah-minimalis-2.jpg', 'caption' => null],
                ],
            ],
            [
                'name' => 'Apartemen Modern - Studio 35m²',
                'slug' => 'apartemen-modern-studio',
                'description' => '<p>Proyek kitchen set compact untuk apartemen studio tipe 35m² di kawasan SCBD. Tantangan utama adalah memaksimalkan ruang terbatas tanpa mengorbankan estetika dan fungsionalitas.</p><p>Solusi yang kami berikan adalah desain kitchen set minimalis dengan kabinet bawah yang memanjang, ditambah bar counter yang berfungsi ganda sebagai meja makan. Warna putih glossy dipilih untuk memberikan ilusi ruang yang lebih luas, dipadukan dengan handle aluminium panjang yang menambah kesan modern.</p><p>Pengerjaan dilakukan dalam 18 hari kerja dengan sistem knock-down untuk memudahkan instalasi di dalam apartemen.</p>',
                'thumbnail' => 'portfolio/apartemen-modern.jpg',
                'category' => 'Apartemen',
                'location' => 'Jakarta Pusat',
                'completed_at' => '2025-09-20',
                'is_published' => true,
                'sort_order' => 2,
                'images' => [
                    ['image' => 'portfolio/gallery/apartemen-1.jpg', 'caption' => null],
                    ['image' => 'portfolio/gallery/apartemen-2.jpg', 'caption' => null],
                ],
            ],
            [
                'name' => 'Villa Mewah - Puncak Bogor',
                'slug' => 'villa-mewah-puncak',
                'description' => '<p>Proyek kitchen set premium untuk villa mewah 2 lantai di kawasan Puncak, Bogor. Klien menginginkan desain yang elegan dan mewah dengan konsep open space yang menyatu dengan ruang keluarga dan ruang makan.</p><p>Kami mendesain kitchen set luxury dengan island table besar yang dilengkapi breakfast bar. Material menggunakan multiplek 18mm dengan finishing cat duco two-tone (putih glossy + navy matte). Top table menggunakan marmer asli 30mm yang memberikan kesan mewah. Fitur unggulan meliputi LED strip lighting otomatis, pull-out pantry, dan wine rack integrated.</p><p>Proyek selesai dalam 35 hari kerja. Hasil akhir melebihi ekspektasi klien dan menjadi salah satu proyek kebanggaan tim kami.</p>',
                'thumbnail' => 'portfolio/villa-mewah.jpg',
                'category' => 'Residensial',
                'location' => 'Bogor',
                'completed_at' => '2025-06-30',
                'is_published' => true,
                'sort_order' => 3,
                'images' => [
                    ['image' => 'portfolio/gallery/villa-1.jpg', 'caption' => null],
                    ['image' => 'portfolio/gallery/villa-2.jpg', 'caption' => null],
                ],
            ],
        ];

        foreach ($portfolios as $data) {
            $images = $data['images'] ?? [];
            unset($data['images']);

            $portfolio = Portfolio::firstOrCreate(['slug' => $data['slug']], $data);

            foreach ($images as $i => $img) {
                PortfolioImage::firstOrCreate([
                    'portfolio_id' => $portfolio->id,
                    'image' => $img['image'],
                ], [
                    'caption' => $img['caption'],
                    'sort_order' => $i + 1,
                ]);
            }
        }

        $this->command->info('3 portfolio berhasil dibuat.');
    }

    private function seedBlog(): void
    {
        $categories = [
            ['name' => 'Tips & Trik', 'slug' => 'tips-trik', 'description' => 'Tips dan trik merawat serta memilih kitchen set.'],
            ['name' => 'Inspirasi Desain', 'slug' => 'inspirasi-desain', 'description' => 'Inspirasi desain kitchen set terkini.'],
        ];

        foreach ($categories as $cat) {
            BlogCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $posts = [
            [
                'blog_category_id' => 1,
                'title' => '5 Tips Memilih Material Kitchen Set yang Tepat',
                'slug' => 'tips-memilih-material-kitchen-set',
                'content' => '<h2>Kenapa Material Itu Penting?</h2>
<p>Memilih material kitchen set adalah keputusan penting yang akan mempengaruhi daya tahan, tampilan, dan budget Anda. Material yang tepat bisa membuat kitchen set bertahan 10-15 tahun bahkan lebih.</p>

<h2>1. MDF (Medium Density Fibreboard)</h2>
<p>MDF adalah pilihan paling populer untuk kitchen set kelas menengah. Harganya terjangkau, permukaannya halus, dan mudah dibentuk. Cocok untuk desain minimalis modern. Finishing HPL membuatnya tahan air dan goresan.</p>

<h2>2. Multiplek / Plywood</h2>
<p>Lebih kuat dari MDF dan tahan terhadap kelembaban. Multiplek 18mm adalah pilihan ideal untuk kitchen set kelas atas. Harganya lebih mahal namun daya tahannya jauh lebih baik.</p>

<h2>3. Blockboard</h2>
<p>Blockboard sangat kuat dan cocok untuk kitchen set dengan beban berat. Konstruksinya yang solid membuatnya tidak mudah melengkung. Cocok untuk kabinet bawah yang menampung banyak peralatan.</p>

<h2>4. HPL (High Pressure Laminate)</h2>
<p>HPL adalah finishing yang melapisi material dasar. Tersedia dalam ratusan motif dan warna. HPL Taco dan Formica adalah merek terpercaya dengan kualitas terbaik. Harga mulai dari Rp180.000/m².</p>

<h2>5. Granit vs Solid Surface untuk Top Table</h2>
<p>Granit lebih tahan panas dan goresan, namun pilihan warnanya terbatas. Solid surface lebih fleksibel untuk desain seamless (tanpa sambungan), namun lebih mudah tergores. Pilih sesuai kebutuhan Anda.</p>

<h3>Kesimpulan</h3>
<p>Sesuaikan material dengan budget, gaya hidup, dan desain yang diinginkan. Konsultasikan dengan tim ahli kami untuk mendapatkan rekomendasi terbaik.</p>',
                'thumbnail' => 'blog/material-kitchen-set.jpg',
                'meta_title' => '5 Tips Memilih Material Kitchen Set yang Tepat',
                'meta_description' => 'Panduan memilih material kitchen set mulai dari MDF, multiplek, blockboard, hingga HPL. Cocok untuk Anda yang sedang merencanakan kitchen set impian.',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'views' => 342,
            ],
            [
                'blog_category_id' => 2,
                'title' => 'Inspirasi Desain Dapur Modern 2026',
                'slug' => 'inspirasi-desain-dapur-modern-2026',
                'content' => '<h2>Tren Desain Dapur 2026</h2>
<p>Tahun 2026 membawa tren desain dapur yang lebih personal, fungsional, dan ramah lingkungan. Berikut adalah inspirasi desain dapur modern yang sedang populer:</p>

<h2>1. Konsep Open Space</h2>
<p>Dapur menyatu dengan ruang keluarga dan ruang makan. Konsep ini membuat rumah terasa lebih luas dan memudahkan interaksi keluarga. Island table menjadi pusat kegiatan memasak, makan, dan berkumpul.</p>

<h2>2. Warna Earth Tone</h2>
<p>Warna-warna alami seperti terracotta, olive green, warm beige, dan clay brown mendominasi tren 2026. Dipadukan dengan aksen kayu alami dan tanaman hias untuk menciptakan suasana hangat dan menenangkan.</p>

<h2>3. Smart Kitchen</h2>
<p>Integrasi teknologi pintar seperti smart lighting otomatis, soket USB terintegrasi, dan smart storage system yang memudahkan aktivitas memasak sehari-hari.</p>

<h2>4. Mixed Material</h2>
<p>Kombinasi berbagai material seperti kayu + beton + logam menciptakan tampilan yang unik dan berkarakter. Kabinet kayu alami dipadukan dengan backsplash beton ekspos dan handle logam hitam.</p>

<h2>5. Minimalis dengan Sentuhan Mewah</h2>
<p>Desain minimalis tidak lagi membosankan. Handle tersembunyi, kabinet tanpa bingkai, dan pencahayaan indirect menciptakan tampilan clean yang elegan. Material premium seperti marmer dan kayu solid memberikan sentuhan mewah.</p>

<h3>Butuh Inspirasi Lebih?</h3>
<p>Kunjungi gallery portfolio kami atau jadwalkan konsultasi gratis dengan tim desainer kami untuk mewujudkan dapur impian Anda.</p>',
                'thumbnail' => 'blog/desain-dapur-modern.jpg',
                'meta_title' => 'Inspirasi Desain Dapur Modern 2026',
                'meta_description' => 'Inspirasi desain dapur modern terkini untuk tahun 2026. Dari konsep open space, warna earth tone, hingga smart kitchen.',
                'status' => 'published',
                'published_at' => now()->subDays(12),
                'views' => 567,
            ],
            [
                'blog_category_id' => 2,
                'title' => 'Panduan Memilih Warna Kitchen Set yang Tepat',
                'slug' => 'panduan-memilih-warna-kitchen-set',
                'content' => '<h2>Warna Mempengaruhi Suasana Dapur</h2>
<p>Pemilihan warna kitchen set bukan hanya soal estetika, tetapi juga mempengaruhi suasana dan fungsionalitas dapur Anda. Berikut panduan lengkap memilih warna yang tepat.</p>

<h2>1. Putih — Klasik Abadi</h2>
<p>Putih adalah pilihan paling aman dan populer. Memberikan kesan bersih, luas, dan terang. Cocok untuk dapur kecil atau minim pencahayaan alami. Padukan dengan aksen kayu atau hitam untuk menghindari kesan steril.</p>

<h2>2. Abu-Abu — Elegan Modern</h2>
<p>Abu-abu memberikan kesan modern, elegan, dan sophisticated. Tersedia dalam berbagai shade dari light grey hingga charcoal. Mudah dipadukan dengan warna lain seperti putih, kayu, atau warna pastel.</p>

<h2>3. Kayu Natural — Hangat & Alami</h2>
<p>Warna kayu alami menciptakan suasana hangat dan nyaman. Cocok untuk gaya Skandinavia, Japandi, atau rustic. Finishing veneer kayu oak, walnut, atau cherry bisa menjadi pilihan.</p>

<h2>4. Warna Bold — Berani & Berkarakter</h2>
<p>Biru navy, hijau forest, atau hitam matte bisa menjadi pilihan berani untuk dapur yang unik. Cocok untuk Anda yang ingin tampil beda. Pastikan pencahayaan cukup dan padukan dengan warna netral.</p>

<h2>5. Two-Tone — Kombinasi Dua Warna</h2>
<p>Tren two-tone menggunakan dua warna berbeda untuk kabinet atas dan bawah. Misalnya kabinet bawah biru navy dan kabinet atas putih. Memberikan dimensi dan karakter pada dapur.</p>

<h3>Tips Memilih Warna</h3>
<ul><li>Sesuaikan dengan konsep rumah secara keseluruhan</li><li>Pertimbangkan pencahayaan alami dan buatan</li><li>Gunakan sample warna HPL atau cat sebelum memutuskan</li><li>Konsultasikan dengan desainer interior untuk hasil terbaik</li></ul>',
                'thumbnail' => 'blog/inspirasi-warna.jpg',
                'meta_title' => 'Panduan Memilih Warna Kitchen Set',
                'meta_description' => 'Panduan lengkap memilih warna kitchen set dari putih klasik, abu-abu modern, hingga warna bold. Dilengkapi tips dari desainer interior.',
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'views' => 891,
            ],
        ];

        foreach ($posts as $data) {
            Post::firstOrCreate(['slug' => $data['slug']], $data);
        }

        $this->command->info('2 kategori blog dan 3 artikel berhasil dibuat.');
    }
}
