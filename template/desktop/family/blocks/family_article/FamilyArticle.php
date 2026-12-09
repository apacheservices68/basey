<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_article;

use template\desktop\family\blocks\FamilyBlock;
use yii\web\NotFoundHttpException;

/**
 * Article page: reads the slug from the URL (/article/<slug>.htm) and loads it through dbHelper.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyArticle extends FamilyBlock
{
    public $id = 'family_article';
    public $related = 6;

    public function params(): array
    {
        return ['related' => 'Number of related articles'];
    }

    protected function renderBlock(): string
    {
        $slug = (string)\Yii::$app->request->get('slug', '');
        $article = $slug !== '' ? z()->dbHelper->getObjectDetailBySlugV2($slug) : null;
        if (!$article) {
            throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
        }
        $this->getView()->title = $article['title'];
        $termId = z()->dbHelper->getPrimaryTermIdV2((int)$article['id']);
        return $this->output([
            'article' => $article,
            'term' => $termId ? z()->dbHelper->getTermByIdV2(self::TAXONOMY_ID, $termId) : null,
            'related' => $this->relatedTo((int)$article['id'], $termId, max(0, (int)$this->related)),
        ]);
    }

    # 12092026 Newest articles sharing the primary term, the article itself left out.
    private function relatedTo(int $articleId, int $termId, int $limit): array
    {
        $items = z()->dbHelper->getListByTermV2(self::TAXONOMY_ID, $termId, $limit + 1);
        $items = array_filter($items, static fn (array $a): bool => (int)$a['id'] !== $articleId);
        return array_slice(array_values($items), 0, $limit);
    }
}
