<?php

namespace Tests\Unit\Services\Invoices;

use App\Services\Invoices\InvoiceCalculationService;
use Tests\TestCase;

class InvoiceCalculationServiceTest extends TestCase
{
    protected InvoiceCalculationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new InvoiceCalculationService();
    }

    public function test_balance_equals_grand_total_minus_amount_paid(): void
    {
        $lines = [$this->service->calculateLine(2, 500, 10)]; // 1000 base, 100 tax, 1100 total

        $totals = $this->service->calculateInvoiceTotals($lines, null, 0, 0);
        $this->assertSame(1100.0, $totals['grand_total']);
        $this->assertSame(1100.0, $totals['balance']);

        // This is the exact formula InvoicePaymentService::recalculate() must
        // keep matching: balance = grand_total - amountPaid.
        $totals = $this->service->calculateInvoiceTotals($lines, null, 0, 400);
        $this->assertSame(1100.0, $totals['grand_total']);
        $this->assertSame(700.0, $totals['balance']);
    }

    public function test_fully_paid_results_in_zero_balance(): void
    {
        $lines = [$this->service->calculateLine(1, 1000, 0)];

        $totals = $this->service->calculateInvoiceTotals($lines, null, 0, 1000);

        $this->assertSame(1000.0, $totals['grand_total']);
        $this->assertSame(0.0, $totals['balance']);
    }

    public function test_percentage_discount_applies_before_balance_calculation(): void
    {
        $lines = [$this->service->calculateLine(1, 1000, 0)];

        $totals = $this->service->calculateInvoiceTotals($lines, 'percentage', 10, 0);

        $this->assertSame(100.0, $totals['discount_amount']);
        $this->assertSame(900.0, $totals['grand_total']);
        $this->assertSame(900.0, $totals['balance']);
    }
}
