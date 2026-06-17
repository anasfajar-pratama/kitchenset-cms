<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\Advantage;
use App\Models\HeroSection;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $setting     = Setting::first() ?? new Setting(['company_name' => 'Kitchen Set Indonesia']);
        $heroes      = HeroSection::where('is_active', true)->orderBy('sort_order')->get();
        $about       = AboutSection::where('is_active', true)->first();
        $advantages  = Advantage::where('is_active', true)->orderBy('sort_order')->get();
        $products    = Product::where('is_published', true)->orderBy('sort_order')->take(6)->get();
        $portfolios  = Portfolio::where('is_published', true)->orderBy('sort_order')->take(6)->get();
        $posts       = Post::published()->latest('published_at')->take(3)->get();

        $stats = [
            ['value' => 500, 'suffix' => '+', 'label' => 'Proyek Selesai', 'icon' => 'cube'],
            ['value' => 98, 'suffix' => '%', 'label' => 'Kepuasan Klien', 'icon' => 'heart'],
            ['value' => 12, 'suffix' => '+', 'label' => 'Tahun Pengalaman', 'icon' => 'clock'],
            ['value' => 25, 'suffix' => '+', 'label' => 'Designer Profesional', 'icon' => 'users'],
        ];

        $testimonials = [
            [
                'name' => 'Ibu Sarah Wijaya',
                'position' => 'Pemilik Rumah, Jakarta',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&h=150&fit=crop&crop=face',
                'rating' => 5,
                'quote' => 'Hasil kitchen set-nya luar biasa! Tepat waktu, rapih, dan sesuai dengan desain yang diinginkan. Sangat merekomendasikan!',
            ],
            [
                'name' => 'Pak Andi Pratama',
                'position' => 'Pengusaha, Bandung',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face',
                'rating' => 5,
                'quote' => 'Profesional dari awal sampai akhir. Konsultasi detail, pengerjaan cepat, dan hasilnya melebihi ekspektasi. Terima kasih tim!',
            ],
            [
                'name' => 'Budi Santoso',
                'position' => 'Arsitek, Surabaya',
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face',
                'rating' => 5,
                'quote' => 'Bekerja sama dengan tim KitchenSet sangat menyenangkan. Mereka paham betul kebutuhan klien dan memberikan solusi terbaik.',
            ],
            [
                'name' => 'Dian Permata',
                'position' => 'Ibu Rumah Tangga, Yogyakarta',
                'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&h=150&fit=crop&crop=face',
                'rating' => 5,
                'quote' => 'Dapur impian saya akhirnya terwujud! Kualitas material bagus, finishing rapi, dan harganya sesuai budget.',
            ],
        ];

        return view('frontend.home', compact(
            'setting', 'heroes', 'about', 'advantages', 'products', 'portfolios', 'posts', 'stats', 'testimonials'
        ));
    }

    public function products()
    {
        $setting  = Setting::first() ?? new Setting();
        $products = Product::where('is_published', true)->orderBy('sort_order')->paginate(12);
        return view('frontend.products', compact('setting', 'products'));
    }

    public function productDetail($slug)
    {
        $setting = Setting::first() ?? new Setting();
        $product = Product::where('slug', $slug)->where('is_published', true)->with('images')->firstOrFail();
        $related = Product::where('is_published', true)->where('id', '!=', $product->id)->take(4)->get();
        return view('frontend.product-detail', compact('setting', 'product', 'related'));
    }

    public function portfolio()
    {
        $setting    = Setting::first() ?? new Setting();
        $portfolios = Portfolio::where('is_published', true)->orderBy('sort_order')->paginate(12);
        return view('frontend.portfolio', compact('setting', 'portfolios'));
    }

    public function portfolioDetail($slug)
    {
        $setting   = Setting::first() ?? new Setting();
        $portfolio = Portfolio::where('slug', $slug)->where('is_published', true)->with('images')->firstOrFail();
        return view('frontend.portfolio-detail', compact('setting', 'portfolio'));
    }

    public function blog()
    {
        $setting  = Setting::first() ?? new Setting();
        $posts    = Post::published()->latest('published_at')->paginate(9);
        return view('frontend.blog', compact('setting', 'posts'));
    }

    public function blogDetail($slug)
    {
        $setting = Setting::first() ?? new Setting();
        $post    = Post::where('slug', $slug)->published()->firstOrFail();
        $post->increment('views');
        $related = Post::published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get();
        return view('frontend.blog-detail', compact('setting', 'post', 'related'));
    }
}
