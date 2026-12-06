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

    public function params(): array
    {
        return ['term' => 'Term (0 = all)', 'number' => 'Number of stories'];
    }

    public function validate(): bool
    {
        parent::validate();
        if ((int)$this->number < 2 || (int)$this->number > 12) {
            $this->addError('number', 'Number must be between 2 and 12.');
        }
        return !$this->hasErrors();
    }

    protected function renderBlock(): string
    {
        $items = (new ArticleFeed())->list((int)$this->term, max(2, (int)$this->number));
        return $items ? $this->render('hero', ['lead' => array_shift($items), 'items' => $items]) : '';
    }
}
