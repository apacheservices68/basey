<?php
# 12062026 Fixture rows match the current zyz_article schema: 2 published, 1 draft, 1 scheduled in the future.
$now = time();
$base = ['body' => 'Fixture body text', 'view' => null, 'category_id' => 1, 'thumbnail_base_url' => null, 'thumbnail_path' => null, 'created_by' => 1, 'updated_by' => 1, 'created_at' => 1392559490, 'updated_at' => 1392559490];
return [
    $base + ['id' => 1, 'slug' => 'test-article-1', 'title' => 'Test Article One', 'status' => 1, 'published_at' => $now - 3600],
    $base + ['id' => 2, 'slug' => 'test-article-2', 'title' => 'Test Article Two', 'status' => 1, 'published_at' => $now - 7200],
    $base + ['id' => 3, 'slug' => 'draft-article', 'title' => 'Draft Article', 'status' => 0, 'published_at' => $now - 3600],
    $base + ['id' => 4, 'slug' => 'future-article', 'title' => 'Future Article', 'status' => 1, 'published_at' => $now + 86400],
];
