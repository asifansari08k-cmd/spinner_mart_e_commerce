<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\ProductVariant;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\User;
use App\Repositories\ProductRepository;
use Database\Seeders\RolesSeeder;
use Illuminate\Http\Request;

beforeEach(function () {
    $this->seed(RolesSeeder::class);

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
});

test('admin can update a product using custom catalog names and an editable sku', function () {
    $brand = Brand::create(['name' => 'Original Brand', 'slug' => 'original-brand']);
    $category = Category::create(['name' => 'Original Category', 'slug' => 'original-category']);
    $subCategory = SubCategory::create([
        'category_id' => $category->id,
        'name' => 'Original Subcategory',
        'slug' => 'original-subcategory',
    ]);
    $tag = Tag::create(['name' => 'Original Tag']);
    $product = Product::create([
        'name' => 'Original Toy',
        'slug' => 'original-toy',
        'sku_code' => 'ORIGINAL-SKU',
        'selling_price' => 100,
    ]);
    ProductDetails::create([
        'product_id' => $product->id,
        'brand_id' => $brand->id,
        'category_id' => $category->id,
        'sub_category_id' => $subCategory->id,
        'short_description' => 'Original description',
    ]);
    $product->tags()->attach($tag);
    ProductVariant::create([
        'product_id' => $product->id,
        'sku_code' => 'ORIGINAL-SKU',
        'selling_price' => 100,
    ]);

    $this->get(route('product.create'))
        ->assertOk()
        ->assertSee('name="tags[]"', false)
        ->assertSee('multiple', false)
        ->assertSee('Select or type Brand');

    $this->get(route('product.edit', $product))
        ->assertOk()
        ->assertSee('name="product_sku"', false)
        ->assertDontSee('readonly', false)
        ->assertSee('tags: true', false)
        ->assertSee('Select or type Category');

    $this->put(route('product.update', $product), [
        'name' => 'Updated Toy',
        'short_description' => 'An updated product',
        'product_sku' => 'UPDATED-SKU',
        'brand' => 'name:Custom Brand',
        'category' => 'name:Custom Category',
        'sub_category' => 'name:Custom Subcategory',
        'buying_price' => 40,
        'selling_price' => 120,
        'tags' => ['id:'.$tag->id, 'name:Custom Tag'],
        'tags_present' => 1,
    ])->assertRedirect(route('product.index'));

    $customBrand = Brand::where('name', 'Custom Brand')->firstOrFail();
    $customCategory = Category::where('name', 'Custom Category')->firstOrFail();
    $customSubCategory = SubCategory::where('name', 'Custom Subcategory')->firstOrFail();
    $customTag = Tag::where('name', 'Custom Tag')->firstOrFail();

    expect($customBrand->slug)->toBe('custom-brand')
        ->and($customCategory->slug)->toBe('custom-category')
        ->and($customSubCategory->category_id)->toBe($customCategory->id)
        ->and($customSubCategory->slug)->toBe('custom-subcategory');

    $this->assertDatabaseHas('product_details', [
        'product_id' => $product->id,
        'brand_id' => $customBrand->id,
        'category_id' => $customCategory->id,
        'sub_category_id' => $customSubCategory->id,
    ]);
    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'sku_code' => 'UPDATED-SKU',
    ]);
    $this->assertDatabaseHas('product_variants', [
        'product_id' => $product->id,
        'sku_code' => 'UPDATED-SKU',
    ]);
    $this->assertDatabaseHas('product_tags', [
        'product_id' => $product->id,
        'tag_id' => $tag->id,
    ]);
    $this->assertDatabaseHas('product_tags', [
        'product_id' => $product->id,
        'tag_id' => $customTag->id,
    ]);
});

test('product creation resolves custom catalog names and links the subcategory', function () {
    $product = ProductRepository::storeByRequest(Request::create('/admin/product/store', 'POST', [
        'name' => 'New Toy',
        'product_sku' => 'NEW-TOY-SKU',
        'short_description' => 'A new toy',
        'buying_price' => 30,
        'selling_price' => 80,
        'brand' => 'name:New Brand',
        'category' => 'name:New Category',
        'sub_category' => 'name:New Subcategory',
        'tags' => ['name:New Tag'],
    ]));

    $category = Category::where('name', 'New Category')->firstOrFail();
    $subCategory = SubCategory::where('name', 'New Subcategory')->firstOrFail();
    $brand = Brand::where('name', 'New Brand')->firstOrFail();
    $tag = Tag::where('name', 'New Tag')->firstOrFail();

    expect($product->details->category_id)->toBe($category->id)
        ->and($product->details->sub_category_id)->toBe($subCategory->id)
        ->and($product->details->brand_id)->toBe($brand->id)
        ->and($subCategory->category_id)->toBe($category->id)
        ->and($product->tags()->whereKey($tag->id)->exists())->toBeTrue();
});
