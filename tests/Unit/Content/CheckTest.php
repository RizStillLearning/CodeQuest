<?php

namespace Tests\Unit\Content;

use App\Content\Check;
use PHPUnit\Framework\TestCase;

class CheckTest extends TestCase
{
    public function test_program_replaces_every_given_value(): void
    {
        $check = new Check(['xp = 80' => 'xp = 50', 'bonus = 15' => 'bonus = 20'], '70');

        $this->assertSame(
            "xp = 50\nbonus = 20\nxp = xp + bonus\nprint(xp)",
            $check->program("xp = 80\nbonus = 15\nxp = xp + bonus\nprint(xp)"),
        );
    }

    public function test_missing_lists_the_given_values_the_learner_changed_or_removed(): void
    {
        $check = new Check(['xp = 80' => 'xp = 50', 'bonus = 15' => 'bonus = 20'], '70');

        $this->assertSame([], $check->missing("xp = 80\nbonus = 15\nprint(xp + bonus)"));
        $this->assertSame(['xp = 80'], $check->missing("xp = 95\nbonus = 15\nprint(xp)"));
        $this->assertSame(['xp = 80', 'bonus = 15'], $check->missing('print(95)'));
    }
}
