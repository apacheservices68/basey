<?php

declare(strict_types=1);

namespace common\components\article;

use Yii;

/**
 * The priority levels an article can take inside a term: 0 = normal, 1..max = priority 1..max.
 * The maximum is set per installation with params `termPriorityMax` (default 3); a site that only uses priority 1 sets it to 1.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class TermPriorityLevels
{
    public const DEFAULT_MAX = 3;
    public const NORMAL = 0;

    public function __construct(private readonly int $max = self::DEFAULT_MAX)
    {
    }

    public static function app(): self
    {
        return new self(max(0, (int)(Yii::$app->params['termPriorityMax'] ?? self::DEFAULT_MAX)));
    }

    public function max(): int
    {
        return $this->max;
    }

    /**
     * @return array<int,string> level => label, for dropdowns
     */
    public function labels(): array
    {
        $labels = [self::NORMAL => t('backend', 'Normal')];
        for ($level = 1; $level <= $this->max; $level++) {
            $labels[$level] = t('backend', 'Priority') . ' ' . $level;
        }
        return $labels;
    }

    # 12072026 Only whole numbers inside 0..max are valid; "2", 2 and 2.0 pass, "x", -1 and 9 do not.
    public function isValid(mixed $value): bool
    {
        return is_numeric($value) && (int)$value == $value && (int)$value >= self::NORMAL && (int)$value <= $this->max;
    }

    # 12072026 Used when saving: a bad value never reaches the table, it simply becomes normal.
    public function clamp(mixed $value): int
    {
        return $this->isValid($value) ? (int)$value : self::NORMAL;
    }
}
