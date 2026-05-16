<?php

namespace Tests\Unit;

use App\Services\Scoring\AwardCalculator;
use Tests\TestCase;

class AwardCalculatorTest extends TestCase
{
    public function test_merge_award_titles_are_unique_and_pipe_separated(): void
    {
        $calc = new AwardCalculator;
        $ref  = new \ReflectionMethod($calc, 'merge');
        $ref->setAccessible(true);

        $this->assertSame('A', $ref->invoke($calc, null, 'A'));
        $this->assertSame('A | B', $ref->invoke($calc, 'A', 'B'));
        $this->assertSame('A | B', $ref->invoke($calc, 'A', 'A | B'));
    }
}
