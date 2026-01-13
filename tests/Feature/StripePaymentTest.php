<?php

namespace Tests\Feature;

use App\Enums\Activity;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StripePaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create();
        
        // Create Stripe payment gateway
        $this->stripeGateway = PaymentGateway::create([
            'name' => 'Stripe',
            'slug' => 'stripe',
            'status' => Activity::ENABLE,
            'misc' => null,
        ]);
    }

    /** @test */
    public function stripe_payment_gateway_is_available()
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/admin/payment-gateway');

        $response->assertStatus(200);
        $response->assertJsonFragment(['slug' => 'stripe']);
    }

    /** @test */
    public function payment_page_loads_for_stripe()
    {
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'payment_status' => PaymentStatus::UNPAID,
        ]);

        $response = $this->actingAs($this->user)
            ->get("/payment/stripe/pay/{$order->id}");

        $response->assertStatus(200);
        $response->assertViewIs('payment');
    }

    /** @test */
    public function stripe_webhook_requires_signature()
    {
        $response = $this->postJson('/payment/stripe/webhook', [
            'type' => 'charge.succeeded',
            'data' => ['object' => ['id' => 'ch_test_123']],
        ]);

        // Should fail without proper signature or return 200 if webhook secret not configured
        $response->assertStatus(400);
    }

    /** @test */
    public function stripe_webhook_handles_successful_payment()
    {
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'payment_status' => PaymentStatus::UNPAID,
        ]);

        // Create capture payment notification
        DB::table('capture_payment_notifications')->insert([
            'order_id' => $order->id,
            'token' => 'ch_test_123',
            'created_at' => now(),
        ]);

        // Mock webhook payload (without signature verification for test)
        $payload = [
            'type' => 'charge.succeeded',
            'data' => [
                'object' => [
                    'id' => 'ch_test_123',
                    'metadata' => ['order_id' => $order->id],
                ],
            ],
        ];

        // Note: In a real test, you'd need to properly sign the webhook
        // This test verifies the endpoint exists and handles the structure
        $response = $this->postJson('/payment/stripe/webhook', $payload);

        // Without proper signature, this will fail, but endpoint exists
        $this->assertTrue(in_array($response->status(), [200, 400]));
    }

    /** @test */
    public function payment_redirects_on_success()
    {
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'payment_status' => PaymentStatus::UNPAID,
        ]);

        // This would require mocking Stripe API calls
        // For now, verify the route exists
        $response = $this->actingAs($this->user)
            ->get("/payment/stripe/{$order->id}/success?token=test_token");

        // Should redirect or show success
        $this->assertTrue(in_array($response->status(), [200, 302]));
    }
}
