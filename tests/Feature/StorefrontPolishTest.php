<?php

use App\Http\Requests\OrderRequest;
use App\Models\Media;
use App\Models\Product;
use App\Models\Slider;
use Database\Seeders\CategorySeeder;
use Database\Seeders\EcommerceSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

it('seeds toy products into their matching categories and remains repeatable', function () {
    Artisan::call('db:seed', ['--class' => CategorySeeder::class, '--force' => true]);
    $legacyMedia = Media::create([
        'type' => 'image',
        'src' => 'frontend/assets/images/slider/slide-1.jpg',
        'name' => 'Old fashion slide',
        'extension' => 'jpg',
    ]);
    Slider::create(['title' => 'Old fashion slide', 'media_id' => $legacyMedia->id]);

    Artisan::call('db:seed', ['--class' => EcommerceSeeder::class, '--force' => true]);
    Artisan::call('db:seed', ['--class' => EcommerceSeeder::class, '--force' => true]);

    $categoryMappings = [
        'Turbo 4x4 Remote Control Stunt Car' => 'rc-cars-drones',
        'Deluxe Kitchen Cooking Playset (32 Pieces)' => 'pretend-play-role-play',
        'Super Soft Huggable Teddy Bear (60cm)' => 'soft-toys-plushies',
        '120-Piece Magnetic Building Blocks Set' => 'building-blocks',
        'Superhero Poseable Action Figure (30cm)' => 'action-figures',
    ];

    foreach ($categoryMappings as $name => $slug) {
        $product = Product::with('details.category', 'details.subCategory')
            ->where('name', $name)
            ->firstOrFail();

        expect($product->details->category->slug)->toBe($slug)
            ->and($product->details->subCategory->category_id)->toBe($product->details->category_id);
    }

    expect(Product::where('sku_code', 'AT-TOY-001')->count())->toBe(1);
    expect(Slider::where('is_active', true)->count())->toBe(3);
});

it('allows checkout without email and rejects non-cod payment methods', function () {
    $payload = [
        'name' => 'Test Customer',
        'country' => 'india',
        'city' => 'Mumbai',
        'postCode' => '400001',
        'phone' => '9876543210',
        'address' => 'Test address',
        'deliveryCharge' => 50,
        'payment_method' => 'cod',
    ];

    $rules = (new OrderRequest)->rules();

    expect(Validator::make($payload, $rules)->passes())->toBeTrue();

    $payload['payment_method'] = 'sslcommerz';

    expect(Validator::make($payload, $rules)->fails())->toBeTrue();
});
