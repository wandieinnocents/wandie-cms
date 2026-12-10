<?php

namespace Tests\Unit\Services\MobileMoney;

use App\Services\MobileMoney\MobileMoneyAnalytics;
use Tests\TestCase;

/**
 * Pure-function tests for the math MobileMoneyAnalytics uses to build KPI cards
 * and provider comparisons. These never touch the database.
 */
class MobileMoneyAnalyticsCalculationTest extends TestCase
{
    public function test_commission_rate_normal_case(): void
    {
        $this->assertSame(1.89, MobileMoneyAnalytics::commissionRate(850000, 45000000));
    }

    public function test_commission_rate_zero_cash_does_not_divide_by_zero(): void
    {
        $this->assertSame(0.0, MobileMoneyAnalytics::commissionRate(500, 0));
    }

    public function test_market_share_percent(): void
    {
        $this->assertSame(58.44, MobileMoneyAnalytics::marketSharePercent(45000000, 77000000));
    }

    public function test_market_share_percent_zero_total(): void
    {
        $this->assertSame(0.0, MobileMoneyAnalytics::marketSharePercent(1000, 0));
    }

    public function test_growth_percent_increase(): void
    {
        $this->assertSame(25.0, MobileMoneyAnalytics::growthPercent(1250, 1000));
    }

    public function test_growth_percent_decrease(): void
    {
        $this->assertSame(-10.0, MobileMoneyAnalytics::growthPercent(900, 1000));
    }

    public function test_growth_percent_is_null_when_no_previous_period_data(): void
    {
        // Guards against a misleading growth figure when there's nothing to compare against.
        $this->assertNull(MobileMoneyAnalytics::growthPercent(1000, 0));
    }
}
