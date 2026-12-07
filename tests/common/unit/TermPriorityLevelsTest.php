<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\article\TermPriorityLevels;

/**
 * Priority levels inside a term (0 normal, 1..max per site).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TermPriorityLevelsTest extends Unit
{
    # 12072026 Default is three levels plus normal.
    public function testDefaultLevels(): void
    {
        $levels = new TermPriorityLevels();
        $this->assertSame(3, $levels->max());
        $this->assertSame([0, 1, 2, 3], array_keys($levels->labels()));
    }

    # 12072026 A site that only uses priority 1 gets just 0 and 1.
    public function testOneLevelSite(): void
    {
        $levels = new TermPriorityLevels(1);
        $this->assertSame([0, 1], array_keys($levels->labels()));
        $this->assertTrue($levels->isValid(1));
        $this->assertFalse($levels->isValid(2));
    }

    # 12072026 Numbers as strings are valid, anything else is not.
    public function testValidity(): void
    {
        $levels = new TermPriorityLevels(3);
        foreach ([0, 1, 3, '2', '0'] as $ok) {
            $this->assertTrue($levels->isValid($ok), var_export($ok, true));
        }
        foreach ([-1, 4, '9', 'x', '', null, 1.5, [], '1.5'] as $bad) {
            $this->assertFalse($levels->isValid($bad), var_export($bad, true));
        }
    }

    # 12072026 Bad values become normal instead of reaching the table.
    public function testClamp(): void
    {
        $levels = new TermPriorityLevels(2);
        $this->assertSame(2, $levels->clamp('2'));
        $this->assertSame(0, $levels->clamp(3));
        $this->assertSame(0, $levels->clamp('abc'));
        $this->assertSame(0, $levels->clamp(null));
    }

    # 12072026 The installation level comes from params termPriorityMax.
    public function testAppUsesParam(): void
    {
        $old = \Yii::$app->params['termPriorityMax'] ?? null;
        \Yii::$app->params['termPriorityMax'] = 1;
        try {
            $this->assertSame(1, TermPriorityLevels::app()->max());
        } finally {
            $old === null ? \Yii::$app->params = array_diff_key(\Yii::$app->params, ['termPriorityMax' => 1]) : \Yii::$app->params['termPriorityMax'] = $old;
        }
    }
}
