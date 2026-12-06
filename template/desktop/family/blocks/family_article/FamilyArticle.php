<?php

declare(strict_types=1);

namespace template\desktop\family\blocks\family_article;

use template\desktop\family\blocks\FamilyBlock;
use template\desktop\family\services\ArticleFeed;
use yii\web\NotFoundHttpException;

/**
 * Article page: reads the slug from the URL (/article/<slug>.htm) and loads it from MySQL.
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
        $feed = new ArticleFeed();
        $slug = (string)\Yii::$app->request->get('slug', '');
        $article = $slug !== '' ? $feed->bySlug($slug) : null;
        if (!$article) {
            throw new NotFoundHttpException(t('frontend', 'Oops! Page not found!'));
        }
        $this->getView()->title = $article->title;
        return $this->render('article', [
            'article' => $article,
            'term' => $feed->primaryTerm((int)$article->id),
            'related' => $feed->related($article, max(0, (int)$this->related)),
        ]);
    }
}
