<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Caregiver;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class CareLinkFullStackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seeded_accounts_caregivers_and_products_exist(): void
    {
        $admin = User::where('email', 'admin@carelink.com')->first();
        $customer = User::where('email', 'user@carelink.com')->first();

        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertNotNull($customer);
        $this->assertSame('customer', $customer->role);

        $this->assertSame(20, Caregiver::count());
        $this->assertSame(3, Product::count());
        $this->assertDatabaseHas('products', ['name' => 'Wheelchair', 'price' => 35000]);
        $this->assertDatabaseHas('products', ['name' => 'Walker', 'price' => 7500]);
        $this->assertDatabaseHas('products', ['name' => 'Adjustable Medical Bed', 'price' => 120000]);
    }

    public function test_public_pages_render_and_navbar_adapts_to_role(): void
    {
        $guestHome = $this->get('/');
        $guestHome->assertOk();
        $guestHome->assertSee('Login');
        $guestHome->assertSee('Register');
        $guestHome->assertDontSee('Admin Dashboard');

        $this->get('/caregiver')->assertOk()->assertSee('Warni Silva');
        $this->get('/sell')->assertOk()->assertSee('Adjustable Medical Bed');
        $this->get('/book')->assertOk()->assertSee('Select Caregiver');
        $this->get('/service')->assertOk();
        $this->get('/careblog')->assertOk();

        $customer = User::where('email', 'user@carelink.com')->first();
        $this->actingAs($customer)->get('/sell')
            ->assertOk()
            ->assertSee('Cart (0)')
            ->assertSee('My Dashboard')
            ->assertSee('Logout');

        $admin = User::where('email', 'admin@carelink.com')->first();
        $this->actingAs($admin)->get('/')
            ->assertOk()
            ->assertSee('Admin Dashboard')
            ->assertSee('Logout');
    }

    public function test_role_based_login_and_registration_redirects(): void
    {
        $this->get('/dashboard')->assertRedirect('/log');
        $this->get('/admin/dashboard')->assertRedirect('/log');

        $this->post('/log', [
            'email' => 'admin@carelink.com',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->post('/logout')->assertRedirect('/log');

        $this->post('/log', [
            'email' => 'user@carelink.com',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->get('/admin/dashboard')->assertForbidden();

        $this->post('/logout');

        $this->post('/regist', [
            'name' => 'New Customer',
            'email' => 'newcust@carelink.com',
            'phone' => '0719998888',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'newcust@carelink.com',
            'role' => 'customer',
        ]);
    }

    public function test_customer_cart_checkout_and_booking_flow(): void
    {
        $customer = User::where('email', 'user@carelink.com')->first();
        $wheelchair = Product::where('name', 'Wheelchair')->first();
        $walker = Product::where('name', 'Walker')->first();
        $caregiver = Caregiver::first();

        $this->actingAs($customer);

        // Add items to cart
        $this->post("/cart/add/{$wheelchair->id}")->assertSessionHas('success');
        $this->post("/cart/add/{$walker->id}")->assertSessionHas('success');
        $this->patch("/cart/update/{$walker->id}", ['action' => 'increase']);

        $cartResponse = $this->get('/cart');
        $cartResponse->assertOk();
        $cartResponse->assertSee('Cart (3)');
        $cartResponse->assertSee('Rs. 50,000');

        // Checkout
        $this->post('/cart/checkout', [
            'delivery_address' => '123 Galle Road, Colombo 03',
            'phone' => '0771234567',
            'payment_method' => 'Cash on Delivery',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'total_amount' => 50000,
            'payment_method' => 'Cash on Delivery',
            'status' => 'Pending',
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_name' => 'Wheelchair',
            'quantity' => 1,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_name' => 'Walker',
            'quantity' => 2,
        ]);
        $this->assertSame(14, $wheelchair->fresh()->stock);
        $this->assertSame(23, $walker->fresh()->stock);

        // Booking
        $this->post('/book', [
            'caregiver_id' => $caregiver->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => '0771234567',
            'district' => 'Colombo',
            'state' => 'Elderly',
            'patient_name' => 'Kamal Perera',
            'gender' => 'Male',
            'age' => 74,
            'date' => '2026-12-20',
            'time' => '09:00',
            'message' => 'Needs morning care',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $customer->id,
            'caregiver_id' => $caregiver->id,
            'patient_name' => 'Kamal Perera',
            'status' => 'Pending',
        ]);

        $dashboard = $this->get('/dashboard');
        $dashboard->assertOk();
        $dashboard->assertSee('Kamal Perera');
        $dashboard->assertSee($caregiver->name);
        $dashboard->assertSee('Rs. 50,000');
        $dashboard->assertSee('Pending');
    }

    public function test_admin_crud_and_status_updates(): void
    {
        $admin = User::where('email', 'admin@carelink.com')->first();
        $customer = User::where('email', 'user@carelink.com')->first();
        $this->actingAs($admin);

        $this->get('/admin/dashboard')->assertOk()->assertSee('Total Caregivers');

        // Caregiver CRUD with real PNG upload
        $tmpCg = tempnam(sys_get_temp_dir(), 'cg_').'.png';
        copy(public_path('images/logo.png'), $tmpCg);
        $caregiverImg = new UploadedFile($tmpCg, 'cg.png', 'image/png', null, true);
        $this->post('/admin/caregivers', [
            'name' => 'Test Caregiver',
            'specialty' => 'Home Nursing',
            'experience_years' => 9,
            'rate_per_day' => 6000,
            'service_area' => 'Colombo',
            'image' => $caregiverImg,
        ])->assertRedirect();

        $createdCaregiver = Caregiver::where('name', 'Test Caregiver')->first();
        $this->assertNotNull($createdCaregiver);
        $this->assertStringStartsWith('uploads/', $createdCaregiver->image);
        $this->assertFileExists(public_path($createdCaregiver->image));
        File::delete(public_path($createdCaregiver->image));
        @unlink($tmpCg);

        $this->put("/admin/caregivers/{$createdCaregiver->id}", [
            'name' => 'Updated Caregiver',
            'specialty' => 'Elder Care',
            'experience_years' => 10,
            'rate_per_day' => 6500,
            'service_area' => 'Kandy',
        ])->assertRedirect();
        $this->assertDatabaseHas('caregivers', ['id' => $createdCaregiver->id, 'name' => 'Updated Caregiver']);

        $this->delete("/admin/caregivers/{$createdCaregiver->id}")->assertRedirect();
        $this->assertDatabaseMissing('caregivers', ['id' => $createdCaregiver->id]);

        // Product CRUD with real PNG upload
        $tmpProd = tempnam(sys_get_temp_dir(), 'prod_').'.png';
        copy(public_path('images/logo.png'), $tmpProd);
        $productImg = new UploadedFile($tmpProd, 'prod.png', 'image/png', null, true);
        $this->post('/admin/products', [
            'name' => 'Oxygen Concentrator',
            'description' => 'Portable medical oxygen concentrator.',
            'price' => 95000,
            'stock' => 5,
            'image' => $productImg,
        ])->assertRedirect();

        $createdProduct = Product::where('name', 'Oxygen Concentrator')->first();
        $this->assertNotNull($createdProduct);
        $this->assertFileExists(public_path($createdProduct->image));
        File::delete(public_path($createdProduct->image));
        @unlink($tmpProd);

        $this->put("/admin/products/{$createdProduct->id}", [
            'name' => 'Oxygen Concentrator Pro',
            'description' => 'Updated description.',
            'price' => 99000,
            'stock' => 7,
        ])->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $createdProduct->id, 'price' => 99000]);

        $this->delete("/admin/products/{$createdProduct->id}")->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $createdProduct->id]);

        // Booking and Order status updates
        $booking = Booking::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => '0770000000',
            'district' => 'Colombo',
            'state' => 'Normal',
            'patient_name' => 'Nimal Silva',
            'gender' => 'Male',
            'age' => 68,
            'preferred_date' => '2026-12-22',
            'preferred_time' => '10:00',
            'status' => 'Pending',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'delivery_address' => 'Colombo 07',
            'phone' => '0770000000',
            'payment_method' => 'Card',
            'total_amount' => 35000,
            'status' => 'Pending',
        ]);

        $this->patch("/admin/bookings/{$booking->id}/status", ['status' => 'Confirmed'])->assertRedirect();
        $this->patch("/admin/orders/{$order->id}/status", ['status' => 'Completed'])->assertRedirect();

        $this->assertSame('Confirmed', $booking->fresh()->status);
        $this->assertSame('Completed', $order->fresh()->status);
    }
}
