<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_hero;

use template\desktop\family\blocks\FamilyBlock;
use template\desktop\family\services\ArticleFeed;

/**
 * Top story (large) plus a few smaller ones, newest first.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyHero extends FamilyBlock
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

    protected function renderBlock(): string
    {
        $feed = new ArticleFeed();
        $number = max(2, (int)$this->number);
        $items = $this->lead === self::LEAD_LATEST ? $feed->list((int)$this->term, $number) : $feed->highlighted((int)$this->term, $number);
        return $items ? $this->render('hero', ['lead' => array_shift($items), 'items' => $items]) : '';
    }
}
