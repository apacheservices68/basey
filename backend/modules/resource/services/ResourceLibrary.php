<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

use backend\modules\resource\config\ResourceConfig;
use backend\modules\resource\models\Resource;
use backend\modules\resource\models\ResourceQuery;

/**
 * Searches the library: free text, type, uploader and date range, paged for infinite scroll.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ResourceLibrary
{
    private const TYPES = [ResourceConfig::CATEGORY_IMAGE, ResourceConfig::CATEGORY_VIDEO, ResourceConfig::CATEGORY_AUDIO, ResourceConfig::CATEGORY_DOCUMENT];

    public function __construct(private readonly ResourcePresenter $presenter = new ResourcePresenter())
    {
    }

    /**
     * @param array<string,mixed> $filters q, type, by, date_from, date_to, page
     * @return array{items:array<int,array<string,mixed>>,page:int,pages:int,total:int}
     */
    public function search(array $filters, int $userId): array
    {
        $query = $this->query($filters, $userId);
        $total = (int)$query->count();
        $pages = max(1, (int)ceil($total / ResourceConfig::PER_PAGE));
        $page = max(1, min((int)($filters['page'] ?? 1), $pages));
        $rows = $query->with('user')->orderBy(['id' => SORT_DESC])->offset(($page - 1) * ResourceConfig::PER_PAGE)->limit(ResourceConfig::PER_PAGE)->all();
        return [
            'items' => array_map(fn (Resource $r): array => $this->presenter->item($r), $rows),
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
        ];
    }

    private function query(array $filters, int $userId): ResourceQuery
    {
        $query = Resource::find()->visible();
        $text = trim((string)($filters['q'] ?? ''));
        if ($text !== '') {
            $query->andWhere(['or', ['like', 'name', $text], ['like', 'path', $text], ['like', 'alt', $text], ['like', 'body', $text]]);
        }
        $type = (string)($filters['type'] ?? 'all');
        # 12072026 "others" is what the old UI sent for documents.
        $query->andFilterWhere(['type' => $type === 'others' ? ResourceConfig::CATEGORY_DOCUMENT : (in_array($type, self::TYPES, true) ? $type : null)]);
        if (($filters['by'] ?? '') === 'me') {
            $query->andWhere(['creator' => $userId]);
        }
        $this->dateRange($query, (string)($filters['date_from'] ?? ''), (string)($filters['date_to'] ?? ''));
        return $query;
    }

    private function dateRange(ResourceQuery $query, string $from, string $to): void
    {
        $start = $from !== '' ? strtotime($from . ' 00:00:00') : false;
        $end = $to !== '' ? strtotime($to . ' 23:59:59') : false;
        $start !== false && $query->andWhere(['>=', 'created_at', $start]);
        $end !== false && $query->andWhere(['<=', 'created_at', $end]);
    }
}
