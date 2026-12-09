<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_list;

use common\components\data\DataProvider;
use common\models\Term;
use template\desktop\family\blocks\FamilyDataBlock;
use yii\data\Pagination;

/**
 * Article list of a term. term = 0 means all, term = -1 means "the term named by the page slug"
 * (page "family-lam-dep" lists term "lam-dep"), so one block fits every category page.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyList extends FamilyDataBlock
{
    public const STYLES = ['section' => 'Section (lead + list)', 'list' => 'List (cards)', 'ranked' => 'Ranked (numbers)', 'compact' => 'Compact'];
    public const TERM_ALL = 0;
    public const TERM_FROM_PAGE = -1;

    public $id = 'family_list';
    public $title = '';
    public $term = self::TERM_ALL;
    public $number = 5;
    public $style = 'section';
    public $order = DataProvider::ORDER_LATEST;
    public $paginate = 0;

    # 12082026 Filled while rendering: both sources share the title term, only the automatic one has a pager.
    private ?array $resolved = null;
    private ?Pagination $pager = null;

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
            ->where(['taxonomy_id' => self::TAXONOMY_ID, 'status' => Term::TERM_STATUS_ACTIVE])->orderBy('name')->indexBy('id')->column();
    }

    protected function prepare(): bool
    {
        $term = $this->resolveTerm();
        $this->resolved = $term ?: null;
        $this->pager = null;
        return $term !== false;
    }

    # 12082026 Automatic source: the term's latest or most viewed articles, split like the arranged positions.
    protected function automaticItems(): array
    {
        $termId = (int)($this->resolved['id'] ?? 0);
        $number = max(1, (int)$this->number);
        $offset = 0;
        if ($this->paginate) {
            $this->pager = new Pagination(['totalCount' => z()->dbHelper->countByTermV2(self::TAXONOMY_ID, $termId), 'pageSize' => $number, 'validatePage' => false]);
            $offset = $this->pager->offset;
        }
        $items = z()->dbHelper->getListByTermV2(self::TAXONOMY_ID, $termId, $number, $offset, (string)$this->order);
        return $this->style === 'section' ? [1 => array_slice($items, 0, 1), 2 => array_slice($items, 1)] : [1 => $items];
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

    protected function renderItems(array $items): string
    {
        $first = $items[1] ?? [];
        $second = $items[2] ?? [];
        if (!$first && !$second && !$this->pager) {
            return '';
        }
        $section = $this->style === 'section';
        return $this->output([
            'style' => $this->style,
            'lead' => $section ? ($first[0] ?? null) : null,
            'items' => $section ? $second : $first,
            'pager' => $this->pager,
            'term' => $this->resolved,
            'title' => $this->title !== '' ? (string)$this->title : ($this->resolved['name'] ?? ''),
        ]);
    }

    /**
     * @return array|null|false null = all articles, false = the named term does not exist
     */
    private function resolveTerm(): array|null|false
    {
        $id = (int)$this->term;
        if ($id === self::TERM_ALL) {
            return null;
        }
        if ($id > 0) {
            return z()->dbHelper->getTermByIdV2(self::TAXONOMY_ID, $id) ?? false;
        }
        $slug = (string)($this->page['slug'] ?? '');
        $name = ($pos = strpos($slug, '-')) === false ? '' : substr($slug, $pos + 1);
        return $name !== '' ? (z()->dbHelper->getTermBySlugV2($name, self::TAXONOMY_ID) ?? false) : false;
    }
}
