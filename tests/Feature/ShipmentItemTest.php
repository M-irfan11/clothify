<?php

namespace Tests\Feature;

use App\Models\ShipmentItem;
use Tests\TestCase;

class ShipmentItemTest extends TestCase
{
    public function test_shipment_item_points_to_the_existing_sale_order_item_model(): void
    {
        $relation = (new ShipmentItem)->salesOrderItem();

        $this->assertSame('sale_order_items', $relation->getRelated()->getTable());
    }
}
