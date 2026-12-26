<?php

namespace App\Repositories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\ProductVariant;
use App\Models\SubCategory;
use App\Models\Tag;
use Arafat\LaravelRepository\Repository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Repositories\MediaRepository;
use Illuminate\Support\Facades\Storage;

class ProductRepository extends Repository
{
    /**
     * base method
     *
     * @method model()
     */
    public static function model()
    {
        return Product::class;
    }

    private static function resolveCatalogId(string $modelClass, mixed $value, array $identity = []): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = trim((string) $value);

        if (preg_match('/^id:(\d+)$/', $value, $matches)) {
            return (int) $modelClass::query()->findOrFail($matches[1])->id;
        }

        if (ctype_digit($value) && $modelClass::query()->whereKey($value)->exists()) {
            return (int) $value;
        }

        $name = str_starts_with($value, 'name:') ? trim(substr($value, 5)) : $value;
        if ($name === '') {
            return null;
        }

        $identity['name'] = $name;
        $existing = $modelClass::query()->where($identity)->first();
        if ($existing) {
            return (int) $existing->id;
        }

        $defaults = [];
        if ($modelClass !== Tag::class) {
            $baseSlug = Str::slug($name);
            $slug = $baseSlug;
            $suffix = 1;

            while ($modelClass::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $suffix++;
            }

            $defaults['slug'] = $slug;
        }

        return (int) $modelClass::query()->firstOrCreate($identity, $defaults)->id;
    }

    private static function resolveCatalogValues(Request $request): array
    {
        $brandId = self::resolveCatalogId(Brand::class, $request->input('brand'));
        $categoryId = self::resolveCatalogId(Category::class, $request->input('category'));
        $subCategoryId = self::resolveCatalogId(
            SubCategory::class,
            $request->input('sub_category'),
            ['category_id' => $categoryId]
        );
        $tagIds = collect($request->input('tags', []))
            ->map(fn ($tag) => self::resolveCatalogId(Tag::class, $tag))
            ->filter()
            ->values()
            ->all();

        return [$brandId, $categoryId, $subCategoryId, $tagIds];
    }

    public static function storeByRequest(Request $request): Product
    {
        [$brandId, $categoryId, $subCategoryId, $tagIds] = self::resolveCatalogValues($request);
        $thumbnail = null;

        if ($request->hasFile("thumbnail")) {
            $thumbnail = MediaRepository::storeByRequest($request->file("thumbnail"), "product", "image");
        }

        $discountPercent = 0;

        if ($request->discount_price && $request->selling_price > 0) {
            $discountPercent = round(
                (($request->selling_price - $request->discount_price) / $request->selling_price) * 100
            );
        }

        $product = self::create([
            "name" => $request->name,
            "sku_code" => $request->product_sku,
            "buying_price" => $request->buying_price,
            "selling_price" => $request->selling_price,
            "discount_price" => $request->discount_price,
            "discount" => $discountPercent,
            "media_id" =>   $thumbnail->id ?? null,
            "is_active" => $request->boolean('is_active'),
            "is_deal_of_the_day" => $request->boolean('is_deal_of_the_day'),
            "is_trending" => $request->boolean('is_trending'),
        ]);

        ProductDetails::create([
            "product_id" => $product->id,
            "brand_id" => $brandId,
            "category_id" => $categoryId,
            "sub_category_id" => $subCategoryId,
            "short_description" => $request->short_description,
            "description" => $request->description,
            "additional_info" => $request->additional_information,
        ]);

        $product->tags()->sync($tagIds);

        $galleryImages = $request->file("gallery_images");
        $mediaIds = [];

        if ($galleryImages) {
            foreach ($galleryImages as $image) {
                $media = MediaRepository::storeByRequest($image, "product", "image");
                $mediaIds[] = $media->id;
            }
        }

        if ($mediaIds > 0) {
            $product->galleries()->sync($mediaIds);
        }

        ProductVariant::create([
            'product_id'    => $product->id,
            'size_id'       => null,
            'color_id'      => null,
            'sku_code'      => $product->sku_code,
            'buying_price'  => $product->buying_price,
            'selling_price' => $product->selling_price,
            "discount_price" => $request->discount_price,
            "discount" => $discountPercent,
        ]);

        return $product;
    }

    public static function updateByRequest(Request $request, Product $product): Product
    {
        return DB::transaction(function () use ($request, $product) {
            [$brandId, $categoryId, $subCategoryId, $tagIds] = self::resolveCatalogValues($request);

            // Thumbnail update
            if ($request->hasFile('thumbnail')) {
                if ($product?->media && Storage::exists($product?->media?->src)) {
                    $thumbnail = MediaRepository::updateByRequest($request->file('thumbnail'), 'product', 'image', $product->media);
                } else {
                    $thumbnail = MediaRepository::storeByRequest($request->file('thumbnail'), 'product', 'image');
                }

                $product->media_id = $thumbnail->id;
                $product->save();
            }

            $discountPercent = 0;

            if ($request->discount_price && $request->selling_price > 0) {
                $discountPercent = round(
                    (($request->selling_price - $request->discount_price) / $request->selling_price) * 100
                );
            }

            $oldSku = $product->sku_code;

            // Product main table
            $product->update([
                'name' => $request->name,
                'sku_code' => $request->product_sku,
                'buying_price' => $request->buying_price,
                'selling_price' => $request->selling_price,
                "discount_price" => $request->discount_price,
                "discount" =>  $discountPercent,
                "is_active" => $request->boolean('is_active'),
                "is_deal_of_the_day" => $request->boolean('is_deal_of_the_day'),
                "is_trending" => $request->boolean('is_trending'),
            ]);

            if ($product->sku_code !== $oldSku) {
                $product->variants()
                    ->whereNull('color_id')
                    ->whereNull('size_id')
                    ->where('sku_code', $oldSku)
                    ->update(['sku_code' => $product->sku_code]);
            }

            // Product details table
            $product->details()->update([
                'brand_id' => $brandId,
                'category_id' => $categoryId,
                'sub_category_id' => $subCategoryId,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'additional_info' => $request->additional_information,
            ]);

            // Tags
            $product->refresh();

            if ($request->has('tags') || $request->has('tags_present')) {
                $product->tags()->sync($tagIds);
            }

            // Delete existing gallery images
            if ($request->deleted_gallery_ids) {

                $ids = explode(',', $request->deleted_gallery_ids);

                $medias = $product->galleries()
                    ->whereIn('media_id', $ids)
                    ->get();

                foreach ($medias as $media) {
                    MediaRepository::deleteByRequest($media);
                }

                $product->galleries()->detach($ids);
            }

            // Add new gallery images
            if ($request->hasFile('gallery_images')) {

                $mediaIds = [];

                foreach ($request->file('gallery_images') as $image) {
                    $media = MediaRepository::storeByRequest($image, 'product', 'image');
                    $mediaIds[] = $media->id;
                }

                if (count($mediaIds)) {
                    $product->galleries()->attach($mediaIds);
                }
            }

            return $product;
        });
    }
}
