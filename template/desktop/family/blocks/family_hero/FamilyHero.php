<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_hero;

use template\desktop\family\blocks\FamilyDataBlock;

/**
 * Top story (large) plus a few smaller ones, newest first.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyHero extends FamilyDataBlock
{
    public $id = 'family_hero';
    public $term = 0;
    public $number = 5;
    # 12072026 "priority": big story = article priority 1 (then 2, 3); "latest": newest article.
    public $lead = self::LEAD_PRIORITY;

    public const LEAD_PRIORITY = 'priority';
    public const LEAD_LATEST = 'latest';

    public function params(): array
    {
        return ['term' => 'Term (0 = all)', 'number' => 'Number of stories', 'lead' => 'Big story picked by'];
    }

    public static function leadOptions(): array
    {
        return [self::LEAD_PRIORITY => 'Article priority (1 = biggest)', self::LEAD_LATEST => 'Newest article'];
    }

    public function validate(): bool
    {
        parent::validate();
        if ((int)$this->number < 2 || (int)$this->number > 12) {
            $this->addError('number', 'Number must be between 2 and 12.');
        }
        if (!array_key_exists((string)$this->lead, self::leadOptions())) {
            $this->addError('lead', 'Unknown lead mode.');
        }
        return !$this->hasErrors();
    }

    # 12082026 Position 1 is the big story, position 2 the column beside it.
    public function arrangementSlots(): array
    {
        return [1 => 1, 2 => max(2, (int)$this->number) - 1];
    }

    # 12082026 Automatic source: priority stories (or the newest), the first one is the big story.
    protected function automaticItems(): array
    {
        $number = max(2, (int)$this->number);
        $items = $this->lead === self::LEAD_LATEST ? $this->latest($number) : $this->highlighted($number);
        return [1 => array_slice($items, 0, 1), 2 => array_slice($items, 1)];
    }

    protected function renderItems(array $items): string
    {
        $lead = $items[1][0] ?? null;
        $side = $items[2] ?? [];
        return $lead || $side ? $this->output(['lead' => $lead, 'items' => $side]) : '';
    }

    private function latest(int $number): array
    {
        return z()->dbHelper->getListByTermV2(self::TAXONOMY_ID, (int)$this->term, $number);
    }

    # 12092026 Priority stories first, padded with the newest ones, no duplicates.
    private function highlighted(int $number): array
    {
        $items = z()->dbHelper->getListByPriorV2(self::TAXONOMY_ID, (int)$this->term, $number);
        if (count($items) >= $number) {
            return $items;
        }
        $seen = array_column($items, 'id');
        $fill = array_filter($this->latest($number + count($seen)), static fn (array $a): bool => !in_array($a['id'], $seen));
        return array_merge($items, array_slice(array_values($fill), 0, $number - count($items)));
    }
}
