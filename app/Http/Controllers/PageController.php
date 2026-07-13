<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the homepage.
     */
    public function home()
    {
        $randomTestimonials = Testimonial::where('is_published', true)
            ->inRandomOrder()
            ->take(3)
            ->get();

        $featuredProducts = Product::query()->take(4)->get();

        return view('home', compact('randomTestimonials', 'featuredProducts'));
    }

    /**
     * Show the portfolio page.
     */
    public function portfolio()
    {
        $products = Product::all();

        return view('portfolio', compact('products'));
    }

    /**
     * Show the custom configurator page.
     */
    public function configurator(\App\Services\PriceCalculatorService $calculator)
    {
        $pricing = [
            'material'  => $calculator->materialPrices(),
            'finishing' => $calculator->finishingPrices(),
            'labor'     => $calculator->laborCosts(),
            'bounds'    => $calculator->bounds(),
        ];
        return view('configurator', compact('pricing'));
    }

    /**
     * Show the order tracking page.
     */
    public function tracking()
    {
        return view('tracking', ['order' => null]);
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show the testimonials page.
     */
    public function testimonials()
    {
        $testimonials = Testimonial::where('is_published', true)->get();

        return view('testimoni', compact('testimonials'));
    }
}
