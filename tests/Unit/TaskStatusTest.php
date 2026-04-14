<?php

namespace Tests\Unit;

use App\Enums\TaskStatus;
use PHPUnit\Framework\TestCase;

class TaskStatusTest extends TestCase
{
    public function test_each_status_has_a_stable_value_and_label(): void
    {
        $this->assertSame('pending', TaskStatus::Pending->value);
        $this->assertSame('Pending', TaskStatus::Pending->label());

        $this->assertSame('in_progress', TaskStatus::InProgress->value);
        $this->assertSame('In progress', TaskStatus::InProgress->label());

        $this->assertSame('completed', TaskStatus::Completed->value);
        $this->assertSame('Completed', TaskStatus::Completed->label());
    }
}
