<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get(route('home'));

        $response->assertRedirect(route('login', absolute: false));
    }

    public function test_guest_is_redirected_to_login_from_root(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login', absolute: false));
    }

    public function test_authenticated_user_is_redirected_to_dashboard_from_root(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_authenticated_user_sees_dashboard_and_dashboard_link_targets_home(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('Total Raw Materials');
        $response->assertSee('href="'.route('home').'"', escape: false);
    }

    public function test_dashboard_totals_reflect_sales_order_changes(): void
    {
        $user = User::factory()->create();
        $now = now();
        $warehouseId = DB::table('warehouses')->insertGetId([
            'warehouse_name' => 'Main Warehouse',
            'warehouse_code' => 'MAIN-001',
            'warehouse_type' => 'both',
            'address' => 'Dhaka',
            'status' => 'active',
            'created_at' => $now,
        ]);
        $customerId = DB::table('customers')->insertGetId([
            'customer_code' => 'CUS-001',
            'customer_name' => 'Test Customer',
            'customer_type' => 'wholesale',
            'phone' => '0123456789',
            'address' => 'Dhaka',
            'buyer_reference' => 'TEST-001',
            'credit_limit' => 0,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $salesOrderId = DB::table('sales_orders')->insertGetId([
            'order_no' => 'SO-TEST-001',
            'customer_id' => $customerId,
            'warehouse_id' => $warehouseId,
            'order_date' => $now->toDateString(),
            'required_date' => $now->toDateString(),
            'subtotal' => 1500,
            'discount_amount' => 0,
            'shipping_cost' => 0,
            'total_amount' => 1500,
            'paid_amount' => 500,
            'payment_status' => 'partial',
            'status' => 'pending',
            'shipping_address' => 'Dhaka',
            'created_by' => $user->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('1 Orders');
        $response->assertSee('Avg. $500');
        $response->assertSee('$1,000');

        DB::table('sales_orders')
            ->where('id', $salesOrderId)
            ->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'paid_amount' => 1500,
            ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('0 Orders');
        $response->assertSee('$1,500');

        DB::table('sales_orders')->where('id', $salesOrderId)->delete();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('0 Orders');
        $response->assertSee('Avg. $0');
    }
}
