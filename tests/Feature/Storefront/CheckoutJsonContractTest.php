<?php

namespace Tests\Feature\Storefront;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CheckoutJsonContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_storefront_checkout_returns_json_instead_of_redirecting(): void
    {
        $response = $this
            ->withSession(['cart.items' => []])
            ->postJson(route('checkout.store'), []);

        $response
            ->assertUnprocessable()
            ->assertHeader('content-type', 'application/json')
            ->assertJsonStructure([
                'message',
                'errors',
            ]);
    }

    public function test_checkout_validation_never_returns_a_302_redirect(): void
    {
        $response = $this->post(route('checkout.store'), [
            'payment_method' => PaymentMethod::CashOnDelivery->value,
        ], [
            'Accept' => 'text/html',
        ]);

        $this->assertSame(422, $response->getStatusCode());
        $response->assertJsonStructure(['message', 'errors']);
    }
}
