<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_customer_create_page(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('customers.create'));

        $response->assertOk()
            ->assertSee('Add customer')
            ->assertSee('name="buyer_reference"', false);
    }

    public function test_customer_creation_redirects_to_customer_index(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->post(route('customers.store'), [
                'customer_code' => 'CUS-001',
                'customer_name' => 'Test Customer',
                'customer_type' => 'retail',
                'phone' => '01700000000',
                'email' => 'customer@example.com',
                'address' => 'Test address',
                'buyer_reference' => 'BUY-001',
                'credit_limit' => '1000.00',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', [
            'customer_code' => 'CUS-001',
            'buyer_reference' => 'BUY-001',
        ]);
    }
}
