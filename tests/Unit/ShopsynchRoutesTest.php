<?php

namespace Tests\Unit;

use Tests\TestCase;

class ShopsynchRoutesTest extends TestCase
{
    public function test_dashboard_route()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_customer_route()
    {
        $response = $this->get('/p/xyz123');
        $response->assertStatus(200);
    }
}
