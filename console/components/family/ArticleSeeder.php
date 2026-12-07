<?php

declare(strict_types=1);

namespace console\components\family;

use lib\external\slugify\Slugify;
use common\models\Term;
use template\desktop\family\services\ArticleFeed;
use Yii;
use yii\db\Query;

/**
 * Creates the sample terms and articles (plus the term links) of the afamily demo site.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArticleSeeder
{
    # 12062026 Marker stored in article.guid so reset() removes only rows made here.
    public const MARKER = 'afamily-demo';

    private readonly Slugify $slugify;

    public function __construct(private readonly string $imageBaseUrl, private readonly array $images)
    {
        $this->slugify = new Slugify();
    }

    /**
     * @return array{terms:int,articles:int}
     */
    public function seed(int $perCategory = 30): array
    {
        $this->seedTaxonomy();
        $termIds = $this->seedTerms();
        $articles = 0;
        foreach (CategoryCatalog::all() as $slug => $category) {
            $articles += $this->seedArticles($slug, $termIds[$slug], $perCategory);
        }
        return ['terms' => count($termIds), 'articles' => $articles];
    }

    public function reset(): void
    {
        $ids = (new Query())->select('id')->from('{{%article}}')->where(['guid' => self::MARKER])->column();
        if ($ids) {
            Yii::$app->db->createCommand()->delete('{{%article_term}}', ['article_id' => $ids])->execute();
            Yii::$app->db->createCommand()->delete('{{%article}}', ['id' => $ids])->execute();
        }
        Term::deleteAll(['taxonomy_id' => ArticleFeed::TAXONOMY_ID]);
        Yii::$app->db->createCommand()->delete('{{%taxonomy}}', ['id' => ArticleFeed::TAXONOMY_ID])->execute();
    }

    private function seedTaxonomy(): void
    {
        if ((new Query())->from('{{%taxonomy}}')->where(['id' => ArticleFeed::TAXONOMY_ID])->exists()) {
            return;
        }
        $now = time();
        Yii::$app->db->createCommand()->insert('{{%taxonomy}}', [
            'id' => ArticleFeed::TAXONOMY_ID, 'name' => 'Afamily', 'description' => 'Terms of the afamily demo site',
            'type' => 'category', 'lang' => 1, 'guid' => ArticleFeed::TAXONOMY_ID, 'created_at' => $now, 'updated_at' => $now,
        ])->execute();
    }

    /**
     * @return array<string,int> term slug => id
     */
    private function seedTerms(): array
    {
        $ids = [];
        $order = 1;
        foreach (CategoryCatalog::all() as $slug => $category) {
            $term = Term::findOne(['slug' => $slug, 'taxonomy_id' => ArticleFeed::TAXONOMY_ID]) ?? new Term();
            $term->setAttributes([
                'name' => $category['name'], 'slug' => $slug, 'description' => $category['description'],
                'order' => $order++, 'status' => Term::TERM_STATUS_ACTIVE, 'parent' => 0, 'taxonomy_id' => ArticleFeed::TAXONOMY_ID,
            ], false);
            $term->save(false);
            $ids[$slug] = (int)$term->id;
        }
        return $ids;
    }

    private function seedArticles(string $categorySlug, int $termId, int $count): int
    {
        $titles = array_slice(CategoryCatalog::titles($categorySlug), 0, $count);
        $existing = (new Query())->select('slug')->from('{{%article}}')->where(['guid' => self::MARKER])->column();
        $rows = [];
        $now = time();
        foreach ($titles as $i => $title) {
            $slug = $this->slugify->slugify($title);
            if (in_array($slug, $existing, true)) {
                continue;
            }
            mt_srand(crc32($slug));
            $image = $this->images[mt_rand(0, count($this->images) - 1)];
            $published = $now - mt_rand(3600, 20 * 86400) - $i * 600;
            $rows[] = [
                'slug' => $slug, 'title' => $title, 'excerpt' => $this->excerpt($categorySlug),
                'description' => $title, 'body' => $this->body($categorySlug),
                'thumbnail_base_url' => $this->imageBaseUrl, 'thumbnail_path' => 'family/' . $image,
                'status' => 1, 'created_by' => 1, 'updated_by' => 1, 'author_name' => 'Ban biên tập',
                'published_at' => $published, 'created_at' => $published, 'updated_at' => $published,
                'type' => '0', 'views' => mt_rand(50, 5000), 'guid' => self::MARKER, 'category_id' => 1,
            ];
        }
        return $rows ? $this->insert($rows, $termId) : 0;
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     */
    private function insert(array $rows, int $termId): int
    {
        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        $db->createCommand()->batchInsert('{{%article}}', array_keys($rows[0]), array_map('array_values', $rows))->execute();
        $ids = (new Query())->select('id')->from('{{%article}}')->where(['slug' => array_column($rows, 'slug')])->column();
        $this->seedPriority($ids);
        $links = array_map(static fn ($id) => [$termId, $id, 1, time(), time()], $ids);
        $db->createCommand()->batchInsert('{{%article_term}}', ['term_id', 'article_id', 'data', 'created_at', 'updated_at'], $links)->execute();
        $tx->commit();
        return count($rows);
    }

    # 12072026 Deterministic demo priority (~4% top story, 10% second, 16% third) stored like the CMS form does.
    private function seedPriority(array $ids): void
    {
        $now = time();
        $rows = [];
        foreach ($ids as $id) {
            $rows[] = [$id, 'priority', (string)self::priorityFor((int)$id), $now, $now];
        }
        Yii::$app->db->createCommand()->batchInsert('{{%article_meta}}', ['article_id', 'meta_key', 'meta_value', 'created_at', 'updated_at'], $rows)->execute();
    }

    public static function priorityFor(int $articleId): int
    {
        $roll = crc32('prior-' . $articleId) % 100;
        return match (true) {
            $roll < 4 => 1,
            $roll < 14 => 2,
            $roll < 30 => 3,
            default => 0,
        };
    }

    private function excerpt(string $category): string
    {
        $pool = CategoryCatalog::sentences($category);
        return $pool[mt_rand(0, count($pool) - 1)] . ' ' . $pool[mt_rand(0, count($pool) - 1)];
    }

    private function body(string $category): string
    {
        $pool = CategoryCatalog::sentences($category);
        $heads = ['Vì sao điều này quan trọng?', 'Những gợi ý thiết thực', 'Một vài lưu ý nhỏ'];
        $html = '';
        foreach ($heads as $n => $head) {
            $html .= "<h2>$head</h2>";
            for ($p = 0; $p < 2; $p++) {
                $html .= '<p>' . implode(' ', array_map(static fn () => $pool[mt_rand(0, count($pool) - 1)], range(1, 3))) . '</p>';
            }
            if ($n === 0) {
                $img = $this->images[mt_rand(0, count($this->images) - 1)];
                $html .= '<img src="' . $this->imageBaseUrl . '/family/' . $img . '" alt="">';
            }
        }
        return $html . '<p><em>Bài viết mẫu phục vụ thử nghiệm giao diện.</em></p>';
    }
}
