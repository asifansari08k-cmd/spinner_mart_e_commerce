<?php

use App\Enums\OrderStatusEnums;
use App\Models\Color;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use Database\Seeders\RolesSeeder;

beforeEach(function () {
    $this->seed(RolesSeeder::class);

    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
});

test('admin order screens show contact, item, and whatsapp details without breaking status updates', function () {
    $color = Color::create([
        'name' => 'Blue',
        'color_code' => '#0000ff',
    ]);
    $size = Size::create(['name' => '4-6 years']);
    $product = Product::create([
        'name' => 'Toy Car',
        'sku_code' => 'TOY-CAR',
        'selling_price' => 100,
    ]);
    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'color_id' => $color->id,
        'size_id' => $size->id,
        'sku_code' => 'TOY-CAR-BLUE-4-6',
        'selling_price' => 100,
        'current_stock' => 5,
    ]);
    $order = Order::create([
        'user_id' => User::factory()->create()->id,
        'subtotal' => 200,
        'grand_total' => 200,
        'order_status' => OrderStatusEnums::PENDING->value,
        'payment_status' => 'pending',
    ]);

    OrderAddress::create([
        'order_id' => $order->id,
        'name' => 'Asha Khan',
        'country' => 'India',
        'city' => 'Delhi',
        'post_code' => '110001',
        'phone' => '987-654-3210',
        'address' => '1 Main Street',
        'address_type' => 'billing',
    ]);
    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_variant_id' => $variant->id,
        'product_name' => 'Toy Car',
        'variant_name' => 'Color: Blue | Size: 4-6 years',
        'sku_code' => 'TOY-CAR-BLUE-4-6',
        'price' => 100,
        'quantity' => 2,
        'subtotal' => 200,
    ]);

    $this->get(route('admin.order.index'))
        ->assertOk()
        ->assertSee('Asha Khan')
        ->assertSee('987-654-3210')
        ->assertSee('Toy Car')
        ->assertSee('Color: Blue | Size: 4-6 years')
        ->assertSee('Qty: 2')
        ->assertSee('₹200.00')
        ->assertSee('wa.me/919876543210?text=', false)
        ->assertSee('target="_blank"', false);

    $this->get(route('admin.order.show', $order))
        ->assertOk()
        ->assertSee('Customer:')
        ->assertSee('Mobile / WhatsApp:')
        ->assertSee('Order%20%23'.$order->id, false)
        ->assertSee('Toy Car')
        ->assertSee('Color: Blue | Size: 4-6 years')
        ->assertSee('wa.me/919876543210?text=', false)
        ->assertSee('Update Order Status');

    $this->put(route('admin.order.status.update', $order), [
        'order_status' => OrderStatusEnums::CONFIRMED->value,
    ])->assertRedirect();

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'order_status' => OrderStatusEnums::CONFIRMED->value,
    ]);
});
