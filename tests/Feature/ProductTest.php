<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the discounted price is automatically calculated on save.
     */
    public function test_discounted_price_is_calculated_correctly(): void
    {
        // Case 1: 20% discount on 100
        $product1 = Product::create([
            'name' => 'Product With 20% Discount',
            'badge' => 'SALE',
            'regular_price' => 100.00,
            'discount_percentage' => 20,
        ]);

        $this->assertEquals(80.00, $product1->discounted_price);
        $this->assertDatabaseHas('products', [
            'id' => $product1->id,
            'discounted_price' => 80.00,
        ]);

        // Case 2: 0% discount on 79.99
        $product2 = Product::create([
            'name' => 'Product With No Discount',
            'badge' => 'NEW',
            'regular_price' => 79.99,
            'discount_percentage' => 0,
        ]);

        $this->assertEquals(79.99, $product2->discounted_price);
    }

    /**
     * Test that validation rules are properly enforced on product creation.
     */
    public function test_product_creation_validation_errors(): void
    {
        Storage::fake('public');

        // Create admin user
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        // Test required name, regular price, discount, and image
        $response = $this->post('/products', []);
        $response->assertSessionHasErrors(['name', 'regular_price', 'discount_percentage', 'image']);

        // Test validation rules (e.g. invalid discount, regular price not numeric, image type invalid)
        $response2 = $this->post('/products', [
            'name' => 'Invalid Product',
            'regular_price' => 'abc', // not numeric
            'discount_percentage' => 105, // > 100
            'image' => UploadedFile::fake()->create('document.pdf', 500, 'application/pdf'), // invalid mime
        ]);

        $response2->assertSessionHasErrors(['regular_price', 'discount_percentage', 'image']);
    }

    /**
     * Test successful product creation with image upload.
     */
    public function test_store_action_uploads_image_and_creates_product(): void
    {
        Storage::fake('public');

        // Create admin user
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        // Use create() which does not require GD extension
        $image = UploadedFile::fake()->create('playstation.png', 150, 'image/png');

        $response = $this->post('/products', [
            'name' => 'Sony PlayStation 5 Slim',
            'badge' => 'HOT',
            'regular_price' => 549.99,
            'discount_percentage' => 15,
            'image' => $image,
        ]);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success');

        // Assert database entry exists with correct calculated price (549.99 - (549.99 * 0.15) = 467.49)
        $this->assertDatabaseHas('products', [
            'name' => 'Sony PlayStation 5 Slim',
            'badge' => 'HOT',
            'regular_price' => 549.99,
            'discount_percentage' => 15,
            'discounted_price' => 467.49,
        ]);

        $product = Product::where('name', 'Sony PlayStation 5 Slim')->first();
        $this->assertNotNull($product->image_path);
        
        // Assert image is stored on fake public disk
        Storage::disk('public')->assertExists($product->image_path);
    }

    /**
     * Test product update action.
     */
    public function test_update_action_modifies_product_and_replaces_image(): void
    {
        Storage::fake('public');

        // Create admin user
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        // Create product using a faked file
        $oldImage = UploadedFile::fake()->create('old.png', 100, 'image/png');
        $product = Product::create([
            'name' => 'Xbox Series X',
            'badge' => 'NEW',
            'image_path' => $oldImage->store('products', 'public'),
            'regular_price' => 499.99,
            'discount_percentage' => 0,
        ]);

        Storage::disk('public')->assertExists($product->image_path);
        $oldImagePath = $product->image_path;

        // Perform edit with new image
        $newImage = UploadedFile::fake()->create('new.jpg', 120, 'image/jpeg');
        $response = $this->put("/products/{$product->id}", [
            'name' => 'Xbox Series X - Special Edition',
            'badge' => 'SALE',
            'regular_price' => 450.00,
            'discount_percentage' => 10,
            'image' => $newImage,
        ]);

        $response->assertRedirect('/products');
        $response->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals('Xbox Series X - Special Edition', $product->name);
        $this->assertEquals('SALE', $product->badge);
        $this->assertEquals(450.00, $product->regular_price);
        $this->assertEquals(10, $product->discount_percentage);
        $this->assertEquals(405.00, $product->discounted_price); // 450 - 45

        // Verify old image was deleted and new image exists
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($product->image_path);
    }

    /**
     * Test product deletion.
     */
    public function test_destroy_action_removes_product_and_deletes_image(): void
    {
        Storage::fake('public');

        // Create admin user
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);

        $image = UploadedFile::fake()->create('gamepad.webp', 80, 'image/webp');
        $product = Product::create([
            'name' => 'Nintendo Switch OLED',
            'badge' => 'SALE',
            'image_path' => $image->store('products', 'public'),
            'regular_price' => 349.99,
            'discount_percentage' => 5,
        ]);

        Storage::disk('public')->assertExists($product->image_path);
        $imagePath = $product->image_path;

        // Delete
        $response = $this->delete("/products/{$product->id}");
        $response->assertRedirect('/products');
        $response->assertSessionHas('success');

        // Assert database and file are gone
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    /**
     * Test wishlist toggle and clear.
     */
    public function test_wishlist_actions(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::create([
            'name' => 'Wishlist Test Product',
            'regular_price' => 10.00,
            'discount_percentage' => 0,
        ]);

        // Toggle - adds to wishlist
        $response = $this->post("/wishlist/{$product->id}/toggle");
        $response->assertSessionHas('wishlist', [$product->id]);

        // Toggle again - removes from wishlist
        $response = $this->post("/wishlist/{$product->id}/toggle");
        $response->assertSessionHas('wishlist', []);

        // Clear wishlist
        session(['wishlist' => [$product->id]]);
        $response = $this->post('/wishlist/clear');
        $response->assertRedirect();
        $this->assertEmpty(session('wishlist', []));
    }

    /**
     * Test cart add, update, remove, and clear.
     */
    public function test_cart_actions(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::create([
            'name' => 'Cart Test Product',
            'regular_price' => 20.00,
            'discount_percentage' => 10,
        ]);

        // Add to cart
        $response = $this->post("/cart/{$product->id}", ['qty' => 2]);
        $response->assertSessionHas('cart', [$product->id => 2]);

        // Update quantity
        $response = $this->patch("/cart/{$product->id}", ['qty' => 5]);
        $response->assertSessionHas('cart', [$product->id => 5]);

        // Remove from cart
        $response = $this->delete("/cart/{$product->id}");
        $response->assertSessionHas('cart', []);

        // Clear cart
        session(['cart' => [$product->id => 3]]);
        $response = $this->post('/cart/clear');
        $response->assertRedirect();
        $this->assertEmpty(session('cart', []));
    }

    /**
     * Test authentication pages render successfully.
     */
    public function test_auth_pages_render_successfully(): void
    {
        $response1 = $this->get('/login');
        $response1->assertStatus(200);

        $response2 = $this->get('/register');
        $response2->assertStatus(200);
    }

    /**
     * Test user registration.
     */
    public function test_user_can_register_successfully(): void
    {
        $response = $this->post('/register', [
            'name' => 'Blin Test',
            'email' => 'blin@gjirafa.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', ['email' => 'blin@gjirafa.com']);
        $this->assertFalse(Auth::check());
    }

    /**
     * Test user login and logout.
     */
    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'testuser@gjirafa.com',
            'password' => Hash::make('secret123'),
        ]);

        // Try incorrect password
        $responseFail = $this->post('/login', [
            'email' => 'testuser@gjirafa.com',
            'password' => 'wrong-pass',
        ]);
        $responseFail->assertSessionHasErrors(['email']);
        $this->assertFalse(Auth::check());

        // Try correct password
        $responseOk = $this->post('/login', [
            'email' => 'testuser@gjirafa.com',
            'password' => 'secret123',
        ]);
        $responseOk->assertRedirect('/products');
        $this->assertTrue(Auth::check());

        // Try logout
        $responseLogout = $this->post('/logout');
        $responseLogout->assertRedirect('/products');
        $this->assertFalse(Auth::check());
    }

    /**
     * Test guest cannot access product management views.
     */
    public function test_guest_cannot_access_product_management_views(): void
    {
        // Create form
        $this->get('/products/create')->assertRedirect('/login');

        // Store
        $this->post('/products', [])->assertRedirect('/login');

        // Edit form
        $product = Product::create([
            'name' => 'Guest Block Test',
            'regular_price' => 5.00,
            'discount_percentage' => 0,
        ]);
        $this->get("/products/{$product->id}/edit")->assertRedirect('/login');

        // Update
        $this->put("/products/{$product->id}", [])->assertRedirect('/login');

        // Delete
        $this->delete("/products/{$product->id}")->assertRedirect('/login');
    }

    /**
     * Test regular user is blocked from product management views (returns 403).
     */
    public function test_regular_user_cannot_access_product_management_views(): void
    {
        // Log in regular user (not admin)
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user);

        // Create form
        $this->get('/products/create')->assertStatus(403);

        // Store
        $this->post('/products', [])->assertStatus(403);

        // Edit form
        $product = Product::create([
            'name' => 'User Block Test',
            'regular_price' => 5.00,
            'discount_percentage' => 0,
        ]);
        $this->get("/products/{$product->id}/edit")->assertStatus(403);

        // Update
        $this->put("/products/{$product->id}", [])->assertStatus(403);

        // Delete
        $this->delete("/products/{$product->id}")->assertStatus(403);
    }

    /**
     * Test AJAX product search functionality and response structure.
     */
    public function test_ajax_product_search(): void
    {
        // Seed some products
        Product::create(['name' => 'Samsung Galaxy S23', 'badge' => 'NEW', 'regular_price' => 799.99, 'discount_percentage' => 0]);
        Product::create(['name' => 'Samsung Galaxy S24 Ultra', 'badge' => 'SALE', 'regular_price' => 1299.99, 'discount_percentage' => 10]);
        Product::create(['name' => 'Sony PlayStation 5', 'badge' => 'HOT', 'regular_price' => 499.99, 'discount_percentage' => 0]);
        Product::create(['name' => 'Apple iPhone 15 Pro', 'badge' => 'NEW', 'regular_price' => 999.99, 'discount_percentage' => 5]);

        // Case 1: Search "s" (should match Samsung Galaxy S23, Samsung Galaxy S24 Ultra, Sony PlayStation 5)
        $response1 = $this->getJson('/products/search?search=s');
        $response1->assertStatus(200);
        $response1->assertJsonStructure(['html', 'count']);
        $this->assertEquals(3, $response1->json('count'));
        $this->assertStringContainsString('Samsung Galaxy S23', $response1->json('html'));
        $this->assertStringContainsString('Samsung Galaxy S24 Ultra', $response1->json('html'));
        $this->assertStringContainsString('Sony PlayStation 5', $response1->json('html'));
        $this->assertStringNotContainsString('Apple iPhone 15 Pro', $response1->json('html'));

        // Case 2: Search "so" (should match Sony PlayStation 5 only)
        $response2 = $this->getJson('/products/search?search=so');
        $this->assertEquals(1, $response2->json('count'));
        $this->assertStringContainsString('Sony PlayStation 5', $response2->json('html'));
        $this->assertStringNotContainsString('Samsung', $response2->json('html'));

        // Case 3: Search "sony" (should match Sony PlayStation 5 case-insensitively)
        $response3 = $this->getJson('/products/search?search=sony');
        $this->assertEquals(1, $response3->json('count'));
        $this->assertStringContainsString('Sony PlayStation 5', $response3->json('html'));

        // Case 4: Search "s" and filter badge "SALE" (should match Samsung Galaxy S24 Ultra)
        $response4 = $this->getJson('/products/search?search=s&badge=SALE');
        $this->assertEquals(1, $response4->json('count'));
        $this->assertStringContainsString('Samsung Galaxy S24 Ultra', $response4->json('html'));
        $this->assertStringNotContainsString('Samsung Galaxy S23', $response4->json('html'));

        // Case 5: Search for non-existing product (should show "friendly No products found" message)
        $response5 = $this->getJson('/products/search?search=NonExisting');
        $this->assertEquals(0, $response5->json('count'));
        $this->assertStringContainsString('Nuk u gjet asnjë produkt', $response5->json('html'));
    }
}

