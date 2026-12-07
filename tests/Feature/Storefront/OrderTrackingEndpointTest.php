<?php

namespace Tests\Feature\Storefront;

use Tests\TestCase;

final class OrderTrackingEndpointTest extends TestCase
{
    public function test_invalid_tracking_request_returns_422_json_not_redirect(): void
    {
        $response = $this->post(route('orders.track.lookup'), []);

        $response
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'order_number',
                    'phone',
                ],
            ]);

        $this->assertFalse($response->isRedirect());
    }
}
