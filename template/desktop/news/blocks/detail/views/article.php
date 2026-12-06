<?php
use yii\bootstrap4\Html;
use yii\helpers\HtmlPurifier;
$alias = Yii::getAlias('@template/desktop/news/blocks/featured/views/');
?>
<div class="section">
    <div class="row">
        <div class="col-md-8 col-lg-9">
            <div id="site-content" class="site-content">
                <div class="row">
                    <div class="col">
                        <div class="left-content">
                            <div class="details-news">
                                <div class="post">
                                    <div class="entry-header">
                                        <div class="entry-thumbnail">
                                            <?php echo Html::img(
                                                Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $data['article']['thumbnail_path'],
                                                    'w' => 825,
                                                    'h' => 471,
                                                    'fit' => 'crop',
                                                ], true),
                                                ['class' => 'img-fluid']
                                            );?>
                                        </div>
                                    </div>
                                    <div class="post-content">
                                        <?php echo $this->renderFile('@template/desktop/news/blocks/featured/views/util.php',['data' => $data]);?>
                                        <h2 class="entry-title">
                                            <?php echo Html::encode($data['article']['title']); ?>
                                        </h2>
                                        <div class="entry-content">
                                            <?php echo HtmlPurifier::process($data['article']['body']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="post google-add">
                        <div class="add inner-add text-center">
                            <a href="#"><img class="img-fluid" src="images/post/google-add.jpg"
                                             alt="Image"/></a>
                        </div>
                    </div>

                    <div class="comments-wrapper">
                        <h1 class="section-title title">Comments</h1>
                        <?php
                        $model = \common\models\Article::findOne(['slug' => $_GET['slug']]);
                        ?>

                        <?php echo \zyz_external\comments\widgets\Comment::widget([
                            'model' => $model,
                            'formId' => 'comment-form',
                            'pjaxContainerId' => 'unique-pjax-container-id'
                        ]); ?>

                    </div>
                    <div class="section">
                        <h1 class="section-title">More in Worlds</h1>
                        <div class="row">
                            <?php foreach($data['related_articles'] as $k => $v):?>
								<div class="col-md-6 col-lg-4">
                                    <?php
                                    echo $this->renderFile($alias . '_item.php',
                                        [
                                            'width' => 255,
                                            'height' => 146,
                                            'type' => 'medium',
                                            'data' => $v
                                        ]);
                                    ?>
								</div>
                            <?php endforeach;?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-3 tr-sticky">
			<div id="sitebar" class="theiaStickySidebar">
				<!-- Ads -->
                <?php
                // render right top blocks on layout
                $adsFeaturedBlock = z()->dbHelper->getBlocksByPageRegion($this->context->page['id'], '3');
                if($adsFeaturedBlock){
                    // Only second ads text
                    $render = new \template\widgets\BlockRenderTemplateWidget();
                    foreach ($adsFeaturedBlock as $k => $block) {
                        if($k == 0) continue;
                        if (!empty($block) && isset($block['type'])) {
                            try {
                                $render->blockRender($block);
                            } catch (Exception $e) {
                                echo "null";
                                Yii::error($e->getMessage() , 'frontend');
                            }
                        }
                    }
                }
                ?>
				<!-- End Ads -->
				<div class="widget">
					<h1 class="section-title title">This is Rising!</h1>
					<ul class="post-list">
                        <?php if(!empty($data['msv_articles'])):?>
                            <?php foreach($data['msv_articles'] as $k => $v):?>
								<li>
                                    <?php
                                    echo $this->renderFile($alias . '_item.php',
                                        [
                                            'width' => 82,
                                            'height' => 82,
                                            'type' => 'small',
                                            'data' => $v,
                                            'renderMeta' => false,
                                            'catTitle' => '<div class="video-catagory"><a href="#">'.$v['category']['title'].'</a></div>',
                                        ]);
                                    ?>
								</li>
                            <?php endforeach;?>
                        <?php endif;?>

					</ul>
				</div>
			</div>
        </div>
    </div>
</div>