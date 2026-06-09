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

        return view('frontend.home', compact(
            'setting', 'heroes', 'about', 'advantages', 'products', 'portfolios', 'posts'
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
