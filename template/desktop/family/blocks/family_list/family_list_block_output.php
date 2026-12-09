<?php
/**
 * @var string $style one of FamilyList::STYLES, the matching file in views/ draws it
 * @var array|null $lead
 * @var array[] $items
 * @var yii\data\Pagination|null $pager
 * @var array|null $term
 * @var string $title
 */
echo $this->render('views/' . $style, ['lead' => $lead, 'items' => $items, 'pager' => $pager, 'term' => $term, 'title' => $title]);
