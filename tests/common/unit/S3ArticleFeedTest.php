<?php declare(strict_types=1);

# 12082026 Disabled while the `s3` service is commented out in docker-compose.yml; uncomment both together.
//
// namespace tests\common\unit;
//
// use common\components\feed\FeedConnections;
// use common\components\feed\FeedIndexer;
// use common\components\feed\FeedStore;
// use common\components\feed\S3Store;
// use common\components\feed\sinks\S3Sink;
// use template\desktop\family\services\ArticleFeed;
// use template\desktop\family\services\S3ArticleSource;
//
// /**
//  * Same contract as ArticleFeedTest, read back from the S3 mock (bucket feedtest). Skipped when S3 is unreachable.
//  *
//  * @author Banh Vinh <apacheservices68@gmail.com>
//  */
// class S3ArticleFeedTest extends ArticleFeedTest
// {
//     private S3Store $s3;
//
//     protected function afterFixtures(): void
//     {
//         try {
//             $this->s3 = FeedConnections::s3();
//             $this->s3->flush();
//         } catch (\Throwable $e) {
//             $this->markTestSkipped('S3 mock unreachable: ' . $e->getMessage());
//         }
//         $sink = new S3Sink($this->s3);
//         $indexer = new FeedIndexer(FeedStore::app(), [$sink]);
//         foreach (['termA', 'termB', 'other'] as $t) {
//             $indexer->syncTerm($this->id[$t]);
//         }
//         foreach ($this->id as $slug => $id) {
//             if (str_starts_with($slug, 'fmtest-')) {
//                 $indexer->syncArticle($id);
//             }
//         }
//         $sink->markBuilt();
//         $this->feed = new ArticleFeed(new S3ArticleSource($this->s3));
//     }
//
//     # 12062026 S3 has no secondary ordering, so "most viewed" falls back to newest first (documented limit).
//     public function testMostViewedOrder(): void
//     {
//         $first = $this->feed->list(0, 1, 0, ArticleFeed::ORDER_VIEWS)[0];
//         $this->assertSame('fmtest-b', $first->slug);
//     }
//
//     protected function _after(): void
//     {
//         parent::_after();
//         FeedStore::app()->flush();
//         if (isset($this->s3)) {
//             $this->s3->flush();
//         }
//     }
// }
