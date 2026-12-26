<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with('media')->get();
        $sliders = Slider::with('media')->where('is_active', 1)->orderBy('serial', 'asc')->get();
        $brands = Brand::with('media')->latest('id')->get();
        $products = fn () => Product::with([
            'media',
            'details.category',
            'tags',
            'variants.color',
            'variants.size',
        ])->where('is_active', 1);

        $topRatedProducts = $products()
            ->orderBy('rating', 'desc')
            ->take(3)
            ->get();

        $interestedProducts = $products()
            ->inRandomOrder()
            ->take(8)
            ->get();

        $dealsOfTheDay = $products()
            ->where('is_deal_of_the_day', 1)
            ->get();

        $trendingProducts = $products()
            ->where('is_trending', 1)
            ->take(8)
            ->get();

        $topSellingProducts = $products()
            ->orderBy('sold_count', 'desc')
            ->take(3)
            ->get();

        $recentlyAdded = $products()
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.index', compact(
            'sliders',
            'categories',
            'brands',
            'topRatedProducts',
            'interestedProducts',
            'dealsOfTheDay',
            'trendingProducts',
            'topSellingProducts',
            'recentlyAdded',
        ));
    }
}
