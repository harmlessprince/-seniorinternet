<?php

namespace Tests\Unit;

use Tests\TestCase;

class ShopSynchUITest extends TestCase
{
    /**
     * Test the base route redirects to dashboard.
     *
     * @return void
     */
    public function test_base_route_redirects_to_dashboard()
    {
        $response = $this->get('/');
        $response->assertRedirect('/merchant/dashboard');
    }

    /**
     * Test merchant onboarding route.
     *
     * @return void
     */
    public function test_merchant_onboarding_route()
    {
        $response = $this->get('/merchant/onboarding');
        $response->assertStatus(200);
        $response->assertSee('ShopSynch');
    }

    /**
     * Test merchant dashboard route.
     *
     * @return void
     */
    public function test_merchant_dashboard_route()
    {
        $response = $this->get('/merchant/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    /**
     * Test merchant orders index route.
     *
     * @return void
     */
    public function test_merchant_orders_index_route()
    {
        $response = $this->get('/merchant/orders');
        $response->assertStatus(200);
        $response->assertSee('Orders');
    }

    /**
     * Test merchant order details route.
     *
     * @return void
     */
    public function test_merchant_order_details_route()
    {
        $response = $this->get('/merchant/orders/1');
        $response->assertStatus(200);
        $response->assertSee('Order #1');
    }

    /**
     * Test merchant settings route.
     *
     * @return void
     */
    public function test_merchant_settings_route()
    {
        $response = $this->get('/merchant/settings');
        $response->assertStatus(200);
        $response->assertSee('Settings');
    }

    /**
     * Test customer checkout route.
     *
     * @return void
     */
    public function test_customer_checkout_route()
    {
        $response = $this->get('/p/xyz123');
        $response->assertStatus(200);
        $response->assertSee('ShoeHub NG');
    }

    /**
     * Test customer success route.
     *
     * @return void
     */
    public function test_customer_success_route()
    {
        $response = $this->get('/p/xyz123/success');
        $response->assertStatus(200);
        $response->assertSee('Payment Successful');
    }
}
