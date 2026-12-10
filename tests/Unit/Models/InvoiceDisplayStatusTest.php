<?php

namespace Tests\Unit\Models;

use App\Models\Invoice;
use Carbon\Carbon;
use Tests\TestCase;

/**
 * Pure in-memory accessor tests — Invoice instances here are never saved, so
 * this never touches the database (this app has no database-backed test
 * harness to run real queries
 * against; see the implementation plan's testing notes).
 */
class InvoiceDisplayStatusTest extends TestCase
{
    protected function makeInvoice(array $attributes): Invoice
    {
        $invoice = new Invoice();
        foreach (array_merge([
            'status' => Invoice::STATUS_COMPLETED,
            'grand_total' => 1000,
            'amount_paid' => 0,
            'balance' => 1000,
            'due_date' => null,
            'sent_at' => null,
        ], $attributes) as $key => $value) {
            $invoice->{$key} = $value;
        }

        return $invoice;
    }

    public function test_draft_status(): void
    {
        $invoice = $this->makeInvoice(['status' => Invoice::STATUS_DRAFT]);

        $this->assertSame(Invoice::DISPLAY_DRAFT, $invoice->display_status);
        $this->assertSame('Draft', $invoice->display_status_label);
        $this->assertSame('secondary', $invoice->display_status_badge);
    }

    public function test_cancelled_status(): void
    {
        $invoice = $this->makeInvoice(['status' => Invoice::STATUS_CANCELLED]);

        $this->assertSame(Invoice::DISPLAY_CANCELLED, $invoice->display_status);
        $this->assertSame('Cancelled', $invoice->display_status_label);
        $this->assertSame('danger', $invoice->display_status_badge);
    }

    public function test_paid_status(): void
    {
        $invoice = $this->makeInvoice(['amount_paid' => 1000, 'balance' => 0]);

        $this->assertSame(Invoice::DISPLAY_PAID, $invoice->display_status);
        $this->assertSame('Paid', $invoice->display_status_label);
        $this->assertSame('success', $invoice->display_status_badge);
    }

    public function test_partially_paid_status_when_not_overdue(): void
    {
        $invoice = $this->makeInvoice([
            'amount_paid' => 400,
            'balance' => 600,
            'due_date' => Carbon::tomorrow(),
        ]);

        $this->assertSame(Invoice::DISPLAY_PARTIALLY_PAID, $invoice->display_status);
        $this->assertSame('Partially Paid', $invoice->display_status_label);
        $this->assertSame('warning', $invoice->display_status_badge);
    }

    public function test_overdue_takes_priority_over_partially_paid(): void
    {
        $invoice = $this->makeInvoice([
            'amount_paid' => 400,
            'balance' => 600,
            'due_date' => Carbon::yesterday(),
        ]);

        $this->assertSame(Invoice::DISPLAY_OVERDUE, $invoice->display_status);
        $this->assertSame('Overdue', $invoice->display_status_label);
        $this->assertSame('danger', $invoice->display_status_badge);
    }

    public function test_overdue_with_no_payment_at_all(): void
    {
        $invoice = $this->makeInvoice([
            'amount_paid' => 0,
            'balance' => 1000,
            'due_date' => Carbon::today()->subDays(5),
        ]);

        $this->assertSame(Invoice::DISPLAY_OVERDUE, $invoice->display_status);
    }

    public function test_sent_status(): void
    {
        $invoice = $this->makeInvoice([
            'amount_paid' => 0,
            'balance' => 1000,
            'due_date' => Carbon::tomorrow(),
            'sent_at' => now(),
        ]);

        $this->assertSame(Invoice::DISPLAY_SENT, $invoice->display_status);
        $this->assertSame('Sent', $invoice->display_status_label);
        $this->assertSame('info', $invoice->display_status_badge);
    }

    public function test_completed_unsent_unpaid_shows_completed_not_draft(): void
    {
        $invoice = $this->makeInvoice([
            'amount_paid' => 0,
            'balance' => 1000,
            'due_date' => null,
            'sent_at' => null,
        ]);

        $this->assertSame(Invoice::DISPLAY_COMPLETED, $invoice->display_status);
        $this->assertSame('Completed', $invoice->display_status_label);
        $this->assertSame('primary', $invoice->display_status_badge);
    }

    public function test_due_today_is_not_overdue(): void
    {
        $invoice = $this->makeInvoice([
            'amount_paid' => 0,
            'balance' => 1000,
            'due_date' => Carbon::today(),
            'sent_at' => now(),
        ]);

        $this->assertSame(Invoice::DISPLAY_SENT, $invoice->display_status);
    }
}
