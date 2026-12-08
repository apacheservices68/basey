<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_list;

use common\models\Term;
use template\desktop\family\blocks\FamilyBlock;
use template\desktop\family\services\ArticleFeed;
use yii\data\Pagination;

/**
 * Article list of a term. term = 0 means all, term = -1 means "the term named by the page slug"
 * (page "family-lam-dep" lists term "lam-dep"), so one block fits every category page.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyList extends FamilyBlock
{
    public const STYLES = ['section' => 'Section (lead + list)', 'list' => 'List (cards)', 'ranked' => 'Ranked (numbers)', 'compact' => 'Compact'];
    public const TERM_ALL = 0;
    public const TERM_FROM_PAGE = -1;

    public $id = 'family_list';
    public $title = '';
    public $term = self::TERM_ALL;
    public $number = 5;
    public $style = 'section';
    public $order = ArticleFeed::ORDER_LATEST;
    public $paginate = 0;

    public function params(): array
    {
        return [
            'title' => 'Title', 'term' => 'Term', 'number' => 'Number', 'style' => 'Style',
            'order' => 'Order', 'paginate' => 'Paginate',
        ];
    }

    public function validate(): bool
    {
        parent::validate();
        if ((int)$this->number < 1 || (int)$this->number > 50) {
            $this->addError('number', 'Number must be between 1 and 50.');
        }
        if (!isset(self::STYLES[$this->style])) {
            $this->addError('style', 'Unknown style.');
        }
        return !$this->hasErrors();
    }

    /**
     * @return array<int,string> term id => name
     */
    public static function terms(): array
    {
        return [self::TERM_FROM_PAGE => '— From page slug —'] + Term::find()->select('name')
            ->where(['taxonomy_id' => ArticleFeed::TAXONOMY_ID, 'status' => Term::TERM_STATUS_ACTIVE])->orderBy('name')->indexBy('id')->column();
    }

    protected function renderBlock(): string
    {
        $feed = new ArticleFeed();
        $term = $this->resolveTerm($feed);
        if ($term === false) {
            return '';
        }
        $picked = $this->arranged($feed);
        if ($picked !== null) {
            return $this->renderList($term, $picked[1], $picked[2] ?? [], null);
        }
        $termId = $term ? (int)$term->id : 0;
        $number = max(1, (int)$this->number);
        $pager = null;
        $offset = 0;
        if ($this->paginate) {
            $pager = new Pagination(['totalCount' => $feed->count($termId), 'pageSize' => $number, 'validatePage' => false]);
            $offset = $pager->offset;
        }
        $items = $feed->list($termId, $number, $offset, (string)$this->order);
        $lead = $this->style === 'section' ? array_slice($items, 0, 1) : $items;
        return $this->renderList($term, $lead, $this->style === 'section' ? array_slice($items, 1) : [], $pager);
    }

    # 12082026 "section" has a big story (position 1) and a short list (position 2); other styles are one list.
    public function arrangementSlots(): array
    {
        # 12082026 A paginated list is an archive, it cannot be hand-picked.
        if ($this->paginate) {
            return [];
        }
        $number = max(1, (int)$this->number);
        if ($this->style !== 'section') {
            return [1 => $number];
        }
        return $number > 1 ? [1 => 1, 2 => $number - 1] : [1 => 1];
    }

    private function renderList(?Term $term, array $first, array $second, ?Pagination $pager): string
    {
        if (!$first && !$second && !$pager) {
            return '';
        }
        $section = $this->style === 'section';
        return $this->render($this->style, [
            'lead' => $section ? ($first[0] ?? null) : null,
            'items' => $section ? $second : $first,
            'pager' => $pager,
            'term' => $term,
            'title' => $this->title !== '' ? (string)$this->title : ($term?->name ?? ''),
        ]);
    }

    /**
     * @return Term|null|false null = all articles, false = the named term does not exist
     */
    private function resolveTerm(ArticleFeed $feed): Term|null|false
    {
        $id = (int)$this->term;
        if ($id === self::TERM_ALL) {
            return null;
        }
        if ($id > 0) {
            return $feed->term($id) ?? false;
        }
        $slug = (string)($this->page['slug'] ?? '');
        $name = ($pos = strpos($slug, '-')) === false ? '' : substr($slug, $pos + 1);
        return $name !== '' ? ($feed->termBySlug($name) ?? false) : false;
    }
}
