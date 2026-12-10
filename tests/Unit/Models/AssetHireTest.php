<?php

namespace Tests\Unit\Models;

use App\Models\AssetHire;
use Carbon\Carbon;
use Tests\TestCase;

/**
 * Pure in-memory accessor tests — AssetHire instances here are never
 * saved, so this never touches the database.
 */
class AssetHireTest extends TestCase
{
    public function test_is_overdue_when_taken_and_end_date_in_past(): void
    {
        Carbon::setTestNow('2026-08-18');

        $hire = new AssetHire();
        $hire->hire_status = AssetHire::HIRE_STATUS_TAKEN;
        $hire->hire_end_date = '2026-08-10';

        $this->assertTrue($hire->isOverdue());
        $this->assertFalse($hire->isDueSoon());

        Carbon::setTestNow();
    }

    public function test_is_not_overdue_when_returned(): void
    {
        Carbon::setTestNow('2026-08-18');

        $hire = new AssetHire();
        $hire->hire_status = AssetHire::HIRE_STATUS_RETURNED;
        $hire->hire_end_date = '2026-08-10';

        $this->assertFalse($hire->isOverdue());

        Carbon::setTestNow();
    }

    public function test_is_due_soon_when_taken_and_end_date_within_next_seven_days(): void
    {
        Carbon::setTestNow('2026-08-18');

        $hire = new AssetHire();
        $hire->hire_status = AssetHire::HIRE_STATUS_TAKEN;
        $hire->hire_end_date = '2026-08-22';

        $this->assertTrue($hire->isDueSoon());
        $this->assertFalse($hire->isOverdue());

        Carbon::setTestNow();
    }

    public function test_is_not_due_soon_when_end_date_further_than_seven_days(): void
    {
        Carbon::setTestNow('2026-08-18');

        $hire = new AssetHire();
        $hire->hire_status = AssetHire::HIRE_STATUS_TAKEN;
        $hire->hire_end_date = '2026-09-01';

        $this->assertFalse($hire->isDueSoon());
        $this->assertFalse($hire->isOverdue());

        Carbon::setTestNow();
    }
}
