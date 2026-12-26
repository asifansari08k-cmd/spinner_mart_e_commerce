<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\{Setting, Category, SubCategory, Brand, Color, Faq, Media, Size, Tag, Product, ProductDetails, ProductVariant, Slider};
use Illuminate\Support\Facades\Cache;

class EcommerceSeeder extends Seeder
{
    public function run(): void
    {
        Cache::forget('site_settings');

        // Site Settings (Key-Value Pair)
        $settings = [
            // Branding
            ['key' => 'store_name', 'value' => 'Ashrittoys', 'group' => 'branding'],
            ['key' => 'store_tagline', 'value' => 'Fun, Safe & Creative Toys for Every Kid', 'group' => 'branding'],
            ['key' => 'site_logo', 'value' => 'frontend/assets/images/logo.png', 'group' => 'branding'],
            ['key' => 'footer_logo', 'value' => 'frontend/assets/images/logo-2.png', 'group' => 'branding'],
            ['key' => 'site_favicon', 'value' => 'frontend/assets/images/favicon.png', 'group' => 'branding'],
            ['key' => 'footer_about_text', 'value' => 'Ashrittoys brings safe, creative, and exciting toys for kids of all ages. Shop RC cars, soft plushies, building blocks, STEM kits, and board games at great prices.', 'group' => 'branding'],

            // Contact
            ['key' => 'phone', 'value' => '+91 98765-00000', 'group' => 'contact'],
            ['key' => 'secondary_phone', 'value' => '+91 98765-11111', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'support@ashrittoys.com', 'group' => 'contact'],
            ['key' => 'address', 'value' => 'Main Market, India', 'group' => 'contact'],
            ['key' => 'address_map', 'value' => '', 'group' => 'contact'],

            // Order & Delivery
            ['key' => 'vat_percentage', 'value' => '5', 'group' => 'order'],
            ['key' => 'shipping_inside_dhaka', 'value' => '50', 'group' => 'order'],
            ['key' => 'return_policy_days', 'value' => '7', 'group' => 'order'],
            ['key' => 'shipping_outside_dhaka', 'value' => '100', 'group' => 'order'],
            ['key' => 'invoice_prefix', 'value' => 'AT-', 'group' => 'order'],

            // Currency
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'currency'],
            ['key' => 'currency_code', 'value' => 'INR', 'group' => 'currency'],

            // Announcement
            ['key' => 'enable_announcement_bar', 'value' => '1', 'group' => 'enable_announcement_bar'],
            ['key' => 'announcement_text', 'value' => 'Welcome to Ashrittoys! Free Gift Wrapping on Orders Above ₹999.', 'group' => 'enable_announcement_bar'],
            ['key' => 'announcement_link', 'value' => '/products', 'group' => 'enable_announcement_bar'],

            // Exciting Offers (Home Page)
            ['key' => 'promo_1_title', 'value' => 'Turbo 4x4 RC Stunt Car', 'group' => 'exciting_offers'],
            ['key' => 'promo_1_price', 'value' => '₹999', 'group' => 'exciting_offers'],
            ['key' => 'promo_1_old_price', 'value' => '₹1,799', 'group' => 'exciting_offers'],
            ['key' => 'promo_1_timer', 'value' => now()->addDays(10)->format('Y-m-d H:i:s'), 'group' => 'exciting_offers'],
            ['key' => 'promo_1_link', 'value' => '/products', 'group' => 'exciting_offers'],
            ['key' => 'promo_1_image', 'value' => '', 'group' => 'exciting_offers'],

            // Promo 2
            ['key' => 'promo_2_title', 'value' => 'New Toy Arrivals', 'group' => 'exciting_offers'],
            ['key' => 'promo_2_offer_text', 'value' => 'Up To 50% Off', 'group' => 'exciting_offers'],
            ['key' => 'promo_2_link', 'value' => '/products', 'group' => 'exciting_offers'],
            ['key' => 'promo_2_image', 'value' => '', 'group' => 'exciting_offers'],
            ['key' => 'show_mega_new_year_sale', 'value' => '1', 'group' => 'exciting_offers'],

            // About Us Page
            ['key' => 'about_hero_heading', 'value' => 'Bringing Joy <span style="color: #8cc63f;">&</span> Imagination to Every Child.', 'group' => 'about_page'],
            ['key' => 'about_hero_description', 'value' => 'At Ashrittoys, we believe playtime sparks creativity and learning. Every toy in our collection is handpicked for safety, durability, and endless fun — from baby rattles and plush companions to RC vehicles and STEM building kits.', 'group' => 'about_page'],
            ['key' => 'about_hero_image', 'value' => 'frontend/assets/images/about.jpg', 'group' => 'about_page'],
            ['key' => 'about_gallery_1_image', 'value' => 'frontend/assets/images/portfolio/1.jpg', 'group' => 'about_page'],
            ['key' => 'about_gallery_2_image', 'value' => 'frontend/assets/images/portfolio/2.jpg', 'group' => 'about_page'],
            ['key' => 'about_gallery_3_image', 'value' => 'frontend/assets/images/portfolio/4.jpg', 'group' => 'about_page'],
            ['key' => 'about_gallery_4_image', 'value' => 'frontend/assets/images/portfolio/3.jpg', 'group' => 'about_page'],

            // Social Media
            ['key' => 'facebook_url', 'value' => 'https://www.facebook.com/ashrittoys', 'group' => 'social_media'],
            ['key' => 'instagram_url', 'value' => 'https://www.instagram.com/ashrittoys', 'group' => 'social_media'],
            ['key' => 'whatsapp_url', 'value' => 'https://wa.me/919876500000', 'group' => 'social_media'],
            ['key' => 'youtube_url', 'value' => '', 'group' => 'social_media'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // Hero Sliders Seeder
        $sliderTitles = [
            1 => 'Ashrittoys Toy Sale',
            2 => 'RC Cars and Drones',
            3 => 'Learning Through Play',
        ];

        Slider::whereHas('media', function ($query) {
            $query->where('src', 'like', 'frontend/assets/images/slider/%');
        })->update(['is_active' => false]);

        for ($i = 1; $i <= 3; $i++) {
            $media = Media::updateOrCreate(['src' => "frontend/assets/images/slider/ashrittoys-slide-$i.svg"], [
                'type' => 'image',
                'src' => "frontend/assets/images/slider/ashrittoys-slide-$i.svg",
                'name' => "Toy Slide $i",
                'extension' => 'svg',
            ]);

            Slider::updateOrCreate(['title' => $sliderTitles[$i]], [
                'title' => $sliderTitles[$i],
                'media_id' => $media->id,
                'subtitle' => null,
                'btn_text' => null,
                'btn_link' => '/shop',
                'is_active' => true,
                'serial' => $i,
            ]);
        }

        // Toy Colors
        $colors = [
            'Red' => '#FF3B30',
            'Blue' => '#007AFF',
            'Yellow' => '#FFCC00',
            'Green' => '#34C759',
            'Pink' => '#FF69B4',
            'Multicolor' => '#FF9500',
        ];
        foreach ($colors as $name => $code) {
            Color::updateOrCreate(['color_code' => $code], ['name' => $name]);
        }

        // Age Groups (using existing Size table)
        $ageGroups = ['0-2 Yrs', '3-5 Yrs', '6-8 Yrs', '9-12 Yrs', '12+ Yrs'];
        foreach ($ageGroups as $age) {
            Size::updateOrCreate(['name' => $age]);
        }

        // Toy Tags
        $tags = ['Best Seller', 'New Arrival', 'STEM & Learning', 'Gift Ready', 'Battery Operated'];
        foreach ($tags as $tag) {
            Tag::updateOrCreate(['name' => $tag]);
        }

        // Toy Brands
        $brands = ['LEGO', 'Hot Wheels', 'Funskool', 'Barbie', 'Nerf', 'Fisher-Price'];
        foreach ($brands as $brandName) {
            Brand::updateOrCreate(['slug' => Str::slug($brandName)], ['name' => $brandName]);
        }

        // Sub Categories
        $categories = Category::all()->keyBy('slug');
        if ($categories->count() > 0) {
            $subLabels = ['Starter Pack', 'Deluxe Edition', 'Gift Combo'];
            foreach ($categories as $category) {
                foreach ($subLabels as $label) {
                    $subName = $category->name . ' - ' . $label;
                    SubCategory::updateOrCreate([
                        'slug' => Str::slug($subName),
                    ], [
                        'category_id' => $category->id,
                        'name' => $subName,
                    ]);
                }
            }
        }

        // Toy Products
        $toyProducts = [
            [
                'name' => 'Turbo 4x4 Remote Control Stunt Car',
                'category_slug' => 'rc-cars-drones',
                'price' => 1499,
                'discount' => 1199,
                'short' => 'High-speed rechargeable 360-degree rotating RC stunt car with LED headlights.',
                'desc' => 'Built with durable shockproof ABS material and all-terrain rubber tires, this 2.4GHz remote control car performs 360-degree spins and drifts indoors and outdoors. Includes USB rechargeable battery.',
            ],
            [
                'name' => '120-Piece Magnetic Building Blocks Set',
                'category_slug' => 'building-blocks',
                'price' => 1899,
                'discount' => 1549,
                'short' => 'Colorful magnetic tiles for creative 3D castles, vehicles, and STEM learning.',
                'desc' => 'Spark creativity and spatial thinking with 120 safe, smooth-edged magnetic tiles. Non-toxic food-grade plastic with strong enclosed magnets suitable for solo or group play.',
            ],
            [
                'name' => 'Super Soft Huggable Teddy Bear (60cm)',
                'category_slug' => 'soft-toys-plushies',
                'price' => 899,
                'discount' => 699,
                'short' => 'Ultra-plush washable stuffed teddy bear with stitched child-safe eyes.',
                'desc' => 'Crafted with hypoallergenic microfiber plush and soft cotton filling, this cuddly teddy bear is the ideal bedtime buddy and birthday gift for toddlers and kids.',
            ],
            [
                'name' => 'Mini Folding Quadcopter Toy Drone',
                'category_slug' => 'rc-cars-drones',
                'price' => 2499,
                'discount' => 1999,
                'short' => 'Easy one-key takeoff beginner drone with propeller guards and altitude hold.',
                'desc' => 'Designed specially for young flyers, this lightweight mini drone features 360-degree flip mode, headless mode, LED night lights, and full blade guards for safe indoor flying.',
            ],
            [
                'name' => 'Die-Cast Metal Racing Car 5-Pack',
                'category_slug' => 'rc-cars-drones',
                'price' => 799,
                'discount' => 649,
                'short' => 'Set of 5 pull-back metallic sports cars with smooth free-wheel action.',
                'desc' => 'Collectible 1:64 scale die-cast metal cars featuring vibrant paint finishes and durable wheels. Compatible with most standard racing track sets.',
            ],
            [
                'name' => 'Wooden Montessori Shape & Color Puzzle',
                'category_slug' => 'educational-stem-toys',
                'price' => 599,
                'discount' => 449,
                'short' => 'Eco-friendly wooden sorting board for early motor skills and color recognition.',
                'desc' => 'Made from smooth natural wood painted with non-toxic water-based colors. Helps toddlers aged 1 to 4 develop hand-eye coordination, counting, and problem-solving skills.',
            ],
            [
                'name' => 'Foam Dart Rapid-Fire Toy Blaster',
                'category_slug' => 'action-figures',
                'price' => 1199,
                'discount' => 949,
                'short' => 'Safe soft-foam dart blaster with 20 EVA darts and quick-load magazine.',
                'desc' => 'Enjoy action-packed outdoor games with soft sponge darts that are safe for indoor and backyard play. Lightweight ergonomic grip with up to 15-meter range.',
            ],
            [
                'name' => 'Junior Doctor Pretend Play Medical Kit',
                'category_slug' => 'pretend-play-role-play',
                'price' => 749,
                'discount' => 599,
                'short' => '18-piece doctor role-play briefcase with light-up stethoscope and thermometer.',
                'desc' => 'Encourages empathy and imaginative role play while helping kids overcome fear of doctor visits. Comes in a handy carry case for neat storage.',
            ],
            [
                'name' => 'DIY Solar Robot 6-in-1 Science Kit',
                'category_slug' => 'educational-stem-toys',
                'price' => 1099,
                'discount' => 899,
                'short' => 'Build 6 different solar-powered moving robots with no batteries required.',
                'desc' => 'An engaging STEM kit that teaches kids renewable energy and basic engineering principles. Includes clear step-by-step illustrated assembly manual.',
            ],
            [
                'name' => 'Classic Family Strategy Board Game Set',
                'category_slug' => 'board-games-puzzles',
                'price' => 699,
                'discount' => null,
                'short' => 'All-in-one indoor board game pack for 2 to 4 players on family game nights.',
                'desc' => 'Bring the whole family together with durable laminated game boards, wooden pawns, and dice. Great for improving strategic thinking and screen-free fun.',
            ],
            [
                'name' => 'Talking & Dancing Musical Cactus Toy',
                'category_slug' => 'soft-toys-plushies',
                'price' => 649,
                'discount' => 499,
                'short' => 'Voice-repeating plush toy with cheerful songs and colorful glowing LEDs.',
                'desc' => 'Repeats everything you say in a funny voice while dancing to cheerful melodies. Soft knitted plush fabric with rechargeable USB cable.',
            ],
            [
                'name' => 'Superhero Poseable Action Figure (30cm)',
                'category_slug' => 'action-figures',
                'price' => 999,
                'discount' => 799,
                'short' => 'Articulated collectible action figure with movable joints and battle accessories.',
                'desc' => 'Detailed 12-inch superhero figure made from rugged child-safe PVC. Features 10 points of articulation for dynamic poses and imaginative adventures.',
            ],
            [
                'name' => 'Kids LCD Writing & Drawing Tablet (12-Inch)',
                'category_slug' => 'educational-stem-toys',
                'price' => 549,
                'discount' => 399,
                'short' => 'Eye-safe colorful doodle pad with one-click erase and lock switch.',
                'desc' => 'Mess-free and paper-free drawing tablet for practicing alphabets, math, and sketching. Ultra-thin, lightweight, and ideal for travel.',
            ],
            [
                'name' => 'Deluxe Kitchen Cooking Playset (32 Pieces)',
                'category_slug' => 'pretend-play-role-play',
                'price' => 1599,
                'discount' => 1299,
                'short' => 'Mini chef kitchen set with realistic stove lights, pots, pans, and play food.',
                'desc' => 'Inspires little chefs with interactive sound effects, play utensils, and cuttable toy vegetables. Smooth rounded edges ensure safe play.',
            ],
            [
                'name' => 'Baby Musical Rattle & Teether Gift Box',
                'category_slug' => 'baby-toddler-toys',
                'price' => 499,
                'discount' => 399,
                'short' => 'BPA-free colorful rattles and soft silicone teethers for newborns and infants.',
                'desc' => 'Specially sized for tiny hands to grip and shake. Gentle rattle sounds stimulate auditory development while soft teethers soothe teething gums.',
            ],
        ];

        $allColors = Color::all()->values();
        $allSizes = Size::all();
        $allBrands = Brand::all();
        $allTags = Tag::all();

        foreach ($toyProducts as $index => $item) {
            $sku = 'AT-TOY-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);

            $category = $categories->get($item['category_slug']);
            if (!$category) {
                throw new \RuntimeException("Missing seeded category [{$item['category_slug']}] for [{$item['name']}].");
            }
            $subCategory = SubCategory::where('category_id', $category->id)->orderBy('id')->first();
            if (!$subCategory) {
                throw new \RuntimeException("Missing subcategory for [{$category->slug}].");
            }

            $product = Product::updateOrCreate(['sku_code' => $sku], [
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'selling_price' => $item['price'],
                'discount_price' => $item['discount'],
                'is_active' => true,
                'sold_count' => 20 + $index,
            ]);

            $product->tags()->sync($allTags->take(2)->pluck('id'));

            ProductDetails::updateOrCreate(['product_id' => $product->id], [
                'brand_id' => $allBrands->isNotEmpty() ? $allBrands[$index % $allBrands->count()]->id : null,
                'category_id' => $category?->id,
                'sub_category_id' => $subCategory?->id,
                'short_description' => $item['short'],
                'description' => $item['desc'],
            ]);

            for ($v = 1; $v <= 2; $v++) {
                ProductVariant::updateOrCreate(['sku_code' => $sku . '-V' . $v], [
                    'product_id' => $product->id,
                    'color_id' => $allColors[($index + $v - 1) % $allColors->count()]->id,
                    'size_id' => $allSizes->values()[($index + $v - 1) % $allSizes->count()]->id,
                    'selling_price' => $product->selling_price,
                    'discount_price' => $product->discount_price,
                    'current_stock' => 20 + $index + $v,
                ]);
            }
        }

        // Toy Shop FAQ Seeder
        $faqs = [
            ['question' => 'Are Ashrittoys products safe for young children?', 'answer' => 'Yes, all our toys are made from non-toxic, child-safe materials and clearly labeled with recommended age groups.'],
            ['question' => 'What is your return policy?', 'answer' => 'You can return or replace any damaged or defective toy within 7 days of delivery.'],
            ['question' => 'How long does delivery take?', 'answer' => 'Standard delivery takes 2-5 business days depending on your city.'],
            ['question' => 'Do you provide gift wrapping?', 'answer' => 'Yes! Free gift wrapping is available on orders above ₹999.'],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}