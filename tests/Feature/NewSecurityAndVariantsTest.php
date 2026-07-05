<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Mail\CustomVerifyEmailMail;
use App\Mail\CustomResetPasswordMail;
use App\Mail\AdminTwoFactorMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NewSecurityAndVariantsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test email verification on registration
     */
    public function test_registration_sends_verification_email(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Sec Test',
            'email' => 'security@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'email' => 'security@test.com',
            'email_verified_at' => null,
        ]);

        Mail::assertSent(CustomVerifyEmailMail::class, function ($mail) {
            return $mail->hasTo('security@test.com') && str_contains($mail->verificationUrl, 'email/verify');
        });
    }

    /**
     * Test admin 2FA flow
     */
    public function test_admin_requires_2fa_to_login(): void
    {
        Mail::fake();

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);
        $admin->markEmailAsVerified();

        // Attempt login
        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.2fa.show'));
        $this->assertNotNull($admin->fresh()->two_factor_code);

        Mail::assertSent(AdminTwoFactorMail::class, function ($mail) {
            return $mail->hasTo('admin@test.com');
        });
    }

    /**
     * Test product variants dynamic pricing in cart
     */
    public function test_cart_supports_variants_and_pricing(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $product = Product::create([
            'name' => 'iPhone 15 Pro',
            'regular_price' => 1000.00,
            'discount_percentage' => 0,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'color' => 'Black Space',
            'capacity' => '256GB',
            'additional_price' => 150.00,
            'stock' => 10,
        ]);

        // Add plain product to cart
        $this->post(route('cart.add', $product), ['qty' => 1]);
        
        // Add variant product to cart
        $this->post(route('cart.add', $product), ['qty' => 1, 'variant_id' => $variant->id]);

        $cart = session('cart');
        $this->assertArrayHasKey($product->id, $cart);
        $this->assertArrayHasKey($product->id . '_' . $variant->id, $cart);

        // Verify Cart View displays both separately
        $response = $this->get(route('cart.index'));
        $response->assertStatus(200);
        $response->assertSee('iPhone 15 Pro');
        $response->assertSee('Black Space');
        $response->assertSee('256GB');
        $response->assertSee('1,150.00 €'); // Variant total price (1000 + 150)
        $response->assertSee('1,000.00 €'); // Plain total price
    }
}
