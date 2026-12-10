<?php

namespace Tests\Unit\Models;

use App\Models\MobileMoneyRecord;
use Tests\TestCase;

/**
 * Pure in-memory accessor tests — MobileMoneyRecord instances here are never
 * saved, so this never touches the database.
 */
class MobileMoneyRecordTest extends TestCase
{
    public function test_commission_rate_accessor(): void
    {
        $record = new MobileMoneyRecord(['closing_cash' => 1500000, 'commission' => 25000]);

        $this->assertSame(1.67, $record->commission_rate);
    }

    public function test_commission_rate_accessor_with_zero_closing_cash(): void
    {
        $record = new MobileMoneyRecord(['closing_cash' => 0, 'commission' => 0]);

        $this->assertSame(0.0, $record->commission_rate);
    }
}
