<?php

declare(strict_types=1);

namespace common\components\feed\sinks;

use common\components\feed\S3Store;

/**
 * Writes the read model as JSON objects. Lists are ordered key listings, so no list file is ever rewritten:
 *   art/{id}  card/{id}  slug/{slug}  term/{id}  termslug/{slug}  m/{id}  built
 *   idx/l/t-{term}/{rev} and idx/l/x-{taxonomy}/{rev}, rev = (MAX - published_at)-(MAX - id)  => newest first.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class S3Sink implements FeedSink
{
    public const MAX = 9999999999;

    public function __construct(private readonly S3Store $store)
    {
    }

    public function name(): string
    {
        return 's3';
    }

    public static function rev(int $publishedAt, int $id): string
    {
        return sprintf('%010d-%010d', self::MAX - $publishedAt, self::MAX - $id);
    }

    public function putArticle(int $id, array $row, array $card): void
    {
        $old = $this->store->getJson("art/$id");
        $oldIdx = $this->store->getJson("m/$id")['keys'] ?? [];
        $idx = [];
        foreach ($row['_terms'] as $t) {
            $idx[] = 'idx/l/t-' . $t['term_id'] . '/' . self::rev((int)$row['published_at'], $id);
            $idx[] = 'idx/l/x-' . $t['taxonomy_id'] . '/' . self::rev((int)$row['published_at'], $id);
        }
        $idx = array_values(array_unique($idx));
        $this->store->putJson("art/$id", $row);
        $this->store->putJson("card/$id", $card);
        $this->store->putJson('slug/' . $row['slug'], ['id' => $id]);
        foreach ($idx as $key) {
            $this->store->putJson($key, ['id' => $id]);
        }
        $stale = array_diff($oldIdx, $idx);
        if ($old && ($old['slug'] ?? '') !== $row['slug']) {
            $stale[] = 'slug/' . $old['slug'];
        }
        $this->store->delete($stale);
        $this->store->putJson("m/$id", ['keys' => $idx]);
    }

    public function removeArticle(int $id): void
    {
        $old = $this->store->getJson("art/$id");
        $keys = array_merge($this->store->getJson("m/$id")['keys'] ?? [], ["art/$id", "card/$id", "m/$id"]);
        if ($old) {
            $keys[] = 'slug/' . $old['slug'];
        }
        $this->store->delete($keys);
    }

    public static function scopedSlug(int $taxonomyId, string $slug): string
    {
        return "termslug/$taxonomyId/$slug";
    }

    public function putTerm(int $id, array $term): void
    {
        $old = $this->store->getJson("term/$id");
        $this->store->putJson("term/$id", $term);
        $this->store->putJson('termslug/' . $term['slug'], $term);
        # 12072026 Slug is unique per taxonomy only; readers of one site use taxonomy + slug.
        $this->store->putJson(self::scopedSlug((int)$term['taxonomy_id'], $term['slug']), $term);
        if ($old && ($old['slug'] !== $term['slug'] || (int)$old['taxonomy_id'] !== (int)$term['taxonomy_id'])) {
            $this->store->delete([self::scopedSlug((int)$old['taxonomy_id'], $old['slug'])]);
            $old['slug'] !== $term['slug'] && $this->store->delete(['termslug/' . $old['slug']]);
        }
    }

    public function removeTerm(int $id): void
    {
        $old = $this->store->getJson("term/$id");
        $this->store->delete(array_filter(["term/$id", $old ? 'termslug/' . $old['slug'] : null, $old ? self::scopedSlug((int)$old['taxonomy_id'], $old['slug']) : null]));
    }

    public function markBuilt(): void
    {
        $this->store->putJson('built', ['at' => time()]);
    }

    public function flush(): void
    {
        $this->store->flush();
    }
}
