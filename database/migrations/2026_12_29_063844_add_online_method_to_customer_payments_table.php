<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(
                'ALTER TABLE customer_payments ADD CONSTRAINT chk_customer_payments_method '
                ."CHECK (method IN ('cash', 'bank', 'cheque', 'mobile', 'online'))"
            );
        }
    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(
                'ALTER TABLE customer_payments DROP CHECK chk_customer_payments_method'
            );
        }
    }
};
