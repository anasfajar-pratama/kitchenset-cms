<?php

namespace Database\Seeders;

use App\Models\Advantage;
use App\Models\Design;
use App\Models\Material;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ExampleDataSeeder::class);

        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@kitchenset.com',
            'password' => Hash::make('password'),
        ]);

        // Settings
        Setting::create([
            'company_name'     => 'Kitchen Set Indonesia',
            'tagline'          => 'Kitchen Set Custom Berkualitas Untuk Rumah Impian Anda',
            'address'          => 'Jl. Contoh No. 123, Jakarta Selatan, DKI Jakarta',
            'phone'            => '021-1234567',
            'whatsapp'         => '6281234567890',
            'email'            => 'info@kitchenset.com',
            'instagram'        => 'https://instagram.com/kitchenset',
            'meta_description' => 'Kitchen Set Custom berkualitas tinggi. Desain minimalis, modern, scandinavian. Konsultasi gratis dan estimasi harga instan.',
        ]);

        // Keunggulan
        $advantages = [
            ['icon' => 'heroicon-o-star',         'title' => 'Kualitas Premium',   'description' => 'Material terbaik dipilih ketat untuk daya tahan dan keindahan kitchen set Anda.'],
            ['icon' => 'heroicon-o-users',         'title' => 'Tim Berpengalaman', 'description' => 'Dikerjakan oleh ahli berpengalaman lebih dari 10 tahun di bidang furniture.'],
            ['icon' => 'heroicon-o-clock',         'title' => 'Tepat Waktu',       'description' => 'Kami berkomitmen menyelesaikan pekerjaan sesuai jadwal yang disepakati.'],
            ['icon' => 'heroicon-o-shield-check',  'title' => 'Bergaransi 2 Tahun','description' => 'Setiap produk dilengkapi garansi 2 tahun untuk kepuasan dan ketenangan pikiran.'],
        ];
        foreach ($advantages as $i => $adv) {
            Advantage::create(array_merge($adv, ['sort_order' => $i + 1, 'is_active' => true]));
        }

        // Bahan (Master Kalkulator)
        $materials = [
            ['name' => 'MDF 18mm',         'price_per_m2' => 250000, 'description' => 'Medium Density Fibreboard 18mm, ringan dan mudah dibentuk.'],
            ['name' => 'Multiplek 18mm',   'price_per_m2' => 350000, 'description' => 'Kayu lapis 18mm, kuat dan tahan lama untuk kitchen set.'],
            ['name' => 'Blockboard 18mm',  'price_per_m2' => 450000, 'description' => 'Blockboard 18mm, sangat kuat cocok untuk beban berat.'],
            ['name' => 'HPL Taco Premium', 'price_per_m2' => 180000, 'description' => 'High Pressure Laminate pilihan, tahan goresan dan panas.'],
            ['name' => 'Plywood 12mm',     'price_per_m2' => 200000, 'description' => 'Plywood berkualitas 12mm untuk aplikasi ringan.'],
        ];
        foreach ($materials as $i => $mat) {
            Material::create(array_merge($mat, ['sort_order' => $i + 1, 'is_active' => true]));
        }

        // Desain / Motif (Master Kalkulator)
        $designs = [
            ['name' => 'Minimalis',    'markup_percentage' => 0,  'description' => 'Desain sederhana, bersih, dan fungsional.'],
            ['name' => 'Scandinavian', 'markup_percentage' => 10, 'description' => 'Inspirasi Skandinavia, natural dan elegan.'],
            ['name' => 'Modern',       'markup_percentage' => 15, 'description' => 'Desain kontemporer dengan sentuhan modern.'],
            ['name' => 'Luxury',       'markup_percentage' => 25, 'description' => 'Desain mewah dengan material dan finishing premium.'],
        ];
        foreach ($designs as $i => $des) {
            Design::create(array_merge($des, ['sort_order' => $i + 1, 'is_active' => true]));
        }
    }
}
