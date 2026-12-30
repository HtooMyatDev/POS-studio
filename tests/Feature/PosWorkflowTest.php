<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PosWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createImage(string $name = 'test.png'): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_admin_can_render_dashboard_and_management_pages(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $category = Category::create(['name' => 'Coffee']);
        $product = Product::create([
            'name' => 'Espresso Beans',
            'price' => 15000,
            'photo' => 'sample.png',
            'description' => 'Fresh roasted beans',
            'category_id' => $category->id,
            'stock' => 2,
        ]);
        $payment = Payment::create([
            'account_type' => 'KBZPay',
            'account_name' => 'POS Store',
            'account_number' => '09987654321',
        ]);

        $this->actingAs($superadmin)->get(route('adminHome'))->assertOk()->assertSee('Espresso Beans');
        $this->actingAs($superadmin)->get(route('list'))->assertOk()->assertSee('Coffee');
        $this->actingAs($superadmin)->get(route('updateCategoryPage', $category->id))->assertOk();
        $this->actingAs($superadmin)->get(route('productList'))->assertOk()->assertSee('Espresso Beans');
        $this->actingAs($superadmin)->get(route('productList', 'amt'))->assertOk()->assertSee('Espresso Beans');
        $this->actingAs($superadmin)->get(route('createProductPage'))->assertOk();
        $this->actingAs($superadmin)->get(route('updatePage', $product->id))->assertOk();
        $this->actingAs($superadmin)->get(route('productDetail', $product->id))->assertOk();
        $this->actingAs($superadmin)->get(route('paymentPage'))->assertOk()->assertSee('09987654321');
        $this->actingAs($superadmin)->get(route('editPaymentPage', $payment->id))->assertOk();
        $this->actingAs($superadmin)->get(route('orderList'))->assertOk();
        $this->actingAs($superadmin)->get(route('saleInfo'))->assertOk();
        $this->actingAs($superadmin)->get(route('adminList'))->assertOk();
        $this->actingAs($superadmin)->get(route('addAdminPage'))->assertOk();
        $this->actingAs($superadmin)->get(route('userList'))->assertOk();
        $this->actingAs($superadmin)->get(route('accountProfile'))->assertOk();
        $this->actingAs($superadmin)->get(route('editProfile'))->assertOk();
        $this->actingAs($superadmin)->get(route('passwordChangePage'))->assertOk();
    }

    public function test_admin_crud_for_category_payment_and_superadmin_protection(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $otherSuperadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin)->post(route('createCategory'), ['categoryName' => 'Tea'])
            ->assertRedirect();
        $this->assertDatabaseHas('categories', ['name' => 'Tea']);
        $this->actingAs($superadmin)->get(route('list'))
            ->assertOk()
            ->assertSee('"title":"Category Created"', false)
            ->assertSee('"icon":"success"', false);

        $this->actingAs($superadmin)->post(route('createPayment'), [
            'accountType' => 'WavePay',
            'accountName' => 'Store Owner',
            'accountNumber' => '09111222333',
        ])->assertRedirect(route('paymentPage'));
        $this->assertDatabaseHas('payments', ['account_number' => '09111222333']);

        // Cannot delete superadmin or self
        $this->actingAs($superadmin)->get(route('adminDelete', $otherSuperadmin->id))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $otherSuperadmin->id]);

        $this->actingAs($superadmin)->get(route('adminDelete', $superadmin->id))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $superadmin->id]);

        // Admin profile update preserves address & validates phone
        $this->actingAs($superadmin)->post(route('updateProfile'), [
            'name' => 'Updated Superadmin',
            'email' => $superadmin->email,
            'phone' => '09444555666',
            'address' => 'Yangon, Myanmar',
        ])->assertRedirect(route('accountProfile'));
        $this->assertDatabaseHas('users', [
            'id' => $superadmin->id,
            'name' => 'Updated Superadmin',
            'address' => 'Yangon, Myanmar',
        ]);

        // Admin password change rejects wrong old password
        $this->actingAs($superadmin)->post(route('passwordChange'), [
            'oldPassword' => 'wrong-pass',
            'newPassword' => 'newpass123',
            'confirmPassword' => 'newpass123',
        ])->assertSessionHasErrors('oldPassword');

        $this->actingAs($superadmin)->post(route('passwordChange'), [
            'oldPassword' => 'password',
            'newPassword' => 'newpass123',
            'confirmPassword' => 'newpass123',
        ])->assertRedirect(route('adminHome'));
        $this->assertTrue(Hash::check('newpass123', $superadmin->fresh()->password));
    }

    public function test_full_user_storefront_checkout_and_admin_order_confirm_flow(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Store Admin']);
        $user = User::factory()->create(['role' => 'user', 'name' => 'Alice Buyer']);
        $otherUser = User::factory()->create(['role' => 'user']);

        $category = Category::create(['name' => 'Snacks']);
        $product = Product::create([
            'name' => 'Matcha Cookie',
            'price' => 5000,
            'photo' => 'cookie.png',
            'description' => 'Crispy green tea cookie',
            'category_id' => $category->id,
            'stock' => 10,
        ]);
        Payment::create([
            'account_type' => 'KBZPay',
            'account_name' => 'Store',
            'account_number' => '09123456789',
        ]);

        // Storefront browse & safe sorting (invalid sort column does not crash)
        $this->actingAs($user)->get(route('userHome', ['sortingRule' => 'invalid,desc']))
            ->assertOk()->assertSee('Matcha Cookie');
        $this->actingAs($user)->get(route('userHome', ['categoryId' => $category->id, 'minVal' => 1000, 'maxVal' => 10000]))
            ->assertOk()->assertSee('Matcha Cookie');
        $this->actingAs($user)->get(route('product#detail', $product->id))
            ->assertOk()->assertSee('Matcha Cookie');
        $this->assertDatabaseHas('action_logs', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'action' => 'seen',
        ]);

        // Comment & rating + ownership protection
        $this->actingAs($user)->post(route('post#comment'), [
            'productID' => $product->id,
            'message' => 'Very tasty!',
        ])->assertRedirect();
        $comment = Comment::where('user_id', $user->id)->firstOrFail();

        $this->actingAs($otherUser)->get(route('comment#delete', $comment->id))->assertRedirect();
        $this->assertDatabaseHas('comments', ['id' => $comment->id]);

        $this->actingAs($user)->post(route('post#rating'), [
            'productID' => $product->id,
            'productRating' => 5,
        ])->assertRedirect();
        $this->assertDatabaseHas('ratings', ['user_id' => $user->id, 'product_id' => $product->id, 'count' => '5']);

        // Contact message
        $this->actingAs($user)->get(route('contact#page'))->assertOk();
        $this->actingAs($user)->post(route('contact'), [
            'title' => 'Delivery question',
            'message' => 'Do you deliver on weekends?',
        ])->assertRedirect(route('contact#page'));
        $this->assertDatabaseHas('contacts', ['user_id' => $user->id, 'title' => 'Delivery question']);

        // Cart add increments existing row and prevents deleting another user's cart
        $this->actingAs($user)->post(route('addToCart'), ['productId' => $product->id, 'quantity' => 1])->assertRedirect();
        $this->actingAs($user)->post(route('addToCart'), ['productId' => $product->id, 'quantity' => 1])->assertRedirect();
        $cart = Cart::where('user_id', $user->id)->where('product_id', $product->id)->firstOrFail();
        $this->assertSame(2, (int) $cart->qty);

        $this->actingAs($otherUser)->postJson(route('deleteCart'), ['cartId' => $cart->id])->assertOk();
        $this->assertDatabaseHas('carts', ['id' => $cart->id]);

        $this->actingAs($user)->get(route('cart'))->assertOk()->assertSee('Matcha Cookie');

        // Store cart calculates authoritative total server-side (2 * 5000 + 2500 = 12500)
        $this->actingAs($user)->postJson(route('product#store#cart'), [
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ])->assertOk()->assertJson(['status' => 'success']);

        $this->actingAs($user)->get(route('product#payment'))->assertOk()->assertSee('12,500');

        // Place order
        $payslip = $this->createImage('payslip.png');
        $this->actingAs($user)->post(route('product#order'), [
            'userName' => $user->name,
            'phone' => '09999888777',
            'address' => '123 Main St',
            'paymentMethod' => 'KBZPay',
            'payslip' => $payslip,
        ])->assertRedirect(route('product#orderList'));

        $order = Order::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(0, (int) $order->status);
        $this->assertDatabaseHas('payment_histories', [
            'order_code' => $order->order_code,
            'total_amt' => '12500',
        ]);
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);

        // Clean up uploaded payslip file
        $history = \App\Models\PaymentHistory::where('order_code', $order->order_code)->first();
        if ($history && file_exists(public_path('payslip/' . $history->payslip_image))) {
            unlink(public_path('payslip/' . $history->payslip_image));
        }

        // Admin views order detail & confirms -> decrements stock & sets confirmed_by
        $this->actingAs($admin)->get(route('orderDetail', $order->order_code))->assertOk()->assertSee('Matcha Cookie');
        $this->actingAs($admin)->postJson(route('orderConfirm'), ['order_code' => $order->order_code])
            ->assertOk()->assertJson(['status' => 'success']);

        $this->assertSame(1, (int) $order->fresh()->status);
        $this->assertSame('Store Admin', $order->fresh()->confirmed_by);
        $this->assertSame(8, (int) $product->fresh()->stock);

        // User sees confirmed order & admin sees confirmed sales
        $this->actingAs($user)->get(route('product#orderList'))->assertOk()->assertSee($order->order_code);
        $this->actingAs($admin)->get(route('saleInfo'))->assertOk()->assertSee($order->order_code);

        // Cancel a separate pending order sets decline_by
        $pendingOrder = Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'count' => 1,
            'status' => 0,
            'order_code' => 'POS-CANCEL1',
            'confirmed_by' => null,
            'decline_by' => null,
        ]);
        $this->actingAs($admin)->postJson(route('orderCancel'), ['orderCode' => 'POS-CANCEL1'])
            ->assertOk();
        $this->assertSame(2, (int) $pendingOrder->fresh()->status);
        $this->assertSame('Store Admin', $pendingOrder->fresh()->decline_by);
    }

    public function test_user_profile_pages_and_validation(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('profile#detail'))->assertOk();
        $this->actingAs($user)->get(route('profile#editPage'))->assertOk();
        $this->actingAs($user)->get(route('profile#password#changePage'))->assertOk();

        $this->actingAs($user)->post(route('profile#edit'), [
            'name' => 'Updated Buyer',
            'email' => $user->email,
            'phone' => '09555666777',
            'address' => 'Mandalay',
        ])->assertRedirect(route('profile#detail'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Buyer',
            'address' => 'Mandalay',
        ]);

        $this->actingAs($user)->post(route('profile#password#change'), [
            'oldPassword' => 'wrong',
            'newPassword' => 'secret123',
            'confirmPassword' => 'secret123',
        ])->assertSessionHasErrors('oldPassword');
    }

    public function test_product_uploads_and_deletes_use_r2_disk_when_configured(): void
    {
        Storage::fake('r2');
        config([
            'filesystems.default' => 'r2',
            'filesystems.disks.r2.url' => 'https://pub-test.r2.dev',
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Merch']);

        $this->actingAs($admin)->post(route('createProduct'), [
            'name' => 'POS Tote Bag',
            'price' => 12000,
            'stock' => 15,
            'categoryId' => $category->id,
            'description' => 'Canvas tote bag',
            'photo' => $this->createImage('tote-bag.png'),
        ])->assertRedirect(route('productList'));

        $product = Product::where('name', 'POS Tote Bag')->firstOrFail();
        $firstPhoto = $product->photo;

        Storage::disk('r2')->assertExists('products/' . $firstPhoto);

        $this->actingAs($admin)->get(route('productList'))
            ->assertOk()
            ->assertSee('https://pub-test.r2.dev/products/' . $firstPhoto, false);

        $this->actingAs($admin)->post(route('update'), [
            'productId' => $product->id,
            'oldImage' => $firstPhoto,
            'name' => 'POS Tote Bag',
            'price' => 13000,
            'stock' => 15,
            'categoryId' => $category->id,
            'description' => 'Updated canvas tote bag',
            'photo' => $this->createImage('tote-bag-v2.png'),
        ])->assertRedirect(route('productList'));

        $secondPhoto = $product->fresh()->photo;
        $this->assertNotSame($firstPhoto, $secondPhoto);
        Storage::disk('r2')->assertMissing('products/' . $firstPhoto);
        Storage::disk('r2')->assertExists('products/' . $secondPhoto);

        $this->actingAs($admin)->get(route('productDelete', $product->id))
            ->assertRedirect();
        Storage::disk('r2')->assertMissing('products/' . $secondPhoto);
    }

    public function test_storefront_shows_empty_catalog_message_when_no_products_exist(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('userHome'))
            ->assertOk()
            ->assertSee('No products available yet')
            ->assertDontSee('No products match your filters');

        $category = Category::create(['name' => 'Drinks']);
        Product::create([
            'name' => 'Iced Latte',
            'price' => 4500,
            'photo' => 'latte.png',
            'description' => 'Cold espresso with milk',
            'category_id' => $category->id,
            'stock' => 5,
        ]);

        $this->actingAs($user)->get(route('userHome', ['searchKey' => 'DoesNotExist']))
            ->assertOk()
            ->assertSee('No products match your filters')
            ->assertDontSee('No products available yet');
    }

    public function test_guests_and_admins_can_browse_public_storefront_and_product_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Bakery']);
        $product = Product::create([
            'name' => 'Almond Croissant',
            'price' => 3500,
            'photo' => 'croissant.png',
            'description' => 'Buttery flaky pastry',
            'category_id' => $category->id,
            'stock' => 8,
        ]);

        // Guest browsing
        $this->get('/')->assertOk()->assertSee('Almond Croissant')->assertSee('Sign in');
        $this->get('/shop')->assertOk()->assertSee('Almond Croissant');
        $this->get('/product/' . $product->id)
            ->assertOk()
            ->assertSee('Almond Croissant')
            ->assertSee('Sign in to Add to Cart');
        $this->assertDatabaseCount('action_logs', 0);

        // Protected actions still require login
        $this->post(route('addToCart'), ['productId' => $product->id, 'quantity' => 1])
            ->assertRedirect('/login');

        // Admin previewing storefront
        $this->actingAs($admin)->get('/')
            ->assertOk()
            ->assertSee('Admin Console')
            ->assertSee('Almond Croissant');
        $this->actingAs($admin)->get('/product/' . $product->id)
            ->assertOk()
            ->assertSee('Edit in Admin Console');
    }
}
