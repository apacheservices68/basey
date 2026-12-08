<?php declare(strict_types=1);

# 12082026 Disabled while the `elasticsearch` service is commented out in docker-compose.yml; uncomment both together.
//
// namespace tests\common\unit;
//
// use common\components\feed\FeedConnections;
// use common\components\feed\FeedIndexer;
// use common\components\feed\FeedStore;
// use common\components\feed\sinks\ElasticSink;
// use template\desktop\family\services\ArticleFeed;
// use template\desktop\family\services\ElasticArticleSource;
//
// /**
//  * Same contract as ArticleFeedTest, read back from Elasticsearch (indices prefixed zyztest). Skipped when it is down.
//  *
//  * @author Banh Vinh <apacheservices68@gmail.com>
//  */
// class ElasticArticleFeedTest extends ArticleFeedTest
// {
//     private ElasticSink $sink;
//
//     protected function afterFixtures(): void
//     {
//         try {
//             $store = FeedConnections::elastic();
//             $this->sink = new ElasticSink($store);
//             $this->sink->flush();
//         } catch (\Throwable $e) {
//             $this->markTestSkipped('Elasticsearch unreachable: ' . $e->getMessage());
//         }
//         $indexer = new FeedIndexer(FeedStore::app(), [$this->sink]);
//         foreach (['termA', 'termB', 'other'] as $t) {
//             $indexer->syncTerm($this->id[$t]);
//         }
//         foreach ($this->id as $slug => $id) {
//             if (str_starts_with($slug, 'fmtest-')) {
//                 $indexer->syncArticle($id);
//             }
//         }
//         $this->sink->markBuilt();
//         $this->feed = new ArticleFeed(new ElasticArticleSource($store));
//     }
//
//     protected function _after(): void
//     {
//         parent::_after();
//         FeedStore::app()->flush();
//         if (isset($this->sink)) {
//             $this->sink->flush();
//         }
//     }
// }
