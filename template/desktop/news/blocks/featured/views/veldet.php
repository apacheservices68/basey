<?php
use yii\bootstrap4\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\LinkPager;

$alias = Yii::getAlias('@template/desktop/news/blocks/featured/views/');
?>

<div class="section">
    <div class="row">
        <div class="col-md-8 col-lg-9">
            <div id="site-content" class="site-content">
                <div class="row">
                    <div class="col-md-6 col-lg-8">
                        <div class="left-content">
                            <div class="section world-news">
                                <?php  $world1 =  array_shift($data[1]);?>
                                <div class="post">
                                    <div class="entry-header">
                                        <div class="entry-thumbnail">
                                            <?php echo Html::img(
                                                Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $world1['article']['thumbnail_path'],
                                                    'w' => 540,
                                                    'h' => 308,
                                                    'fit' => 'crop',
                                                ], true),
                                                ['class' => 'img-fluid','alt' => $world1['article']['title']]
                                            );?>
                                        </div>
                                    </div>
                                    <div class="post-content">
                                        <?php echo $this->renderFile('@template/desktop/news/blocks/featured/views/util.php',['data' => $world1]);?>
                                        <h2 class="entry-title">
                                            <?php echo Html::a(
                                                Html::encode($world1['article']['title']),
                                                ['view/index', 'slug'=>$world1['article']['slug']],
                                                []
                                            ); ?>
                                        </h2>
                                        <div class="entry-content">
                                            <p>Text of the printing and typesetting industry orem Ipsum has been
                                                the industry standard dummy text ever since the when an unknown
                                                printer took a galley of type and scrambled it to make a type
                                                specimen book ......</p>
                                        </div>
                                    </div>
                                    <div class="list-post">
                                        <ul>
                                            <?php foreach($data[1] as $k => $v):?>
                                                <li>
                                                    <?php echo Html::a(
                                                        $v['article']['title'] . '<i class="fa fa-angle-right"></i>',
                                                        ['view/index', 'slug'=>$v['article']['slug']],
                                                        []
                                                    ); ?>
                                                </li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<?php
					if(!empty(($data[2]))):
					$world1 = array_shift($data[2]);
					?>
                    <div class="col-md-6 col-lg-4">
                        <div class="middle-content">
                            <div class="section video-section">
                                <div class="post video-post medium-post">
                                    <div class="entry-header">
                                        <div class="entry-thumbnail">
                                            <?php echo Html::img(
                                                Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $world1['article']['thumbnail_path'],
                                                    'w' => 255,
                                                    'h' => 144,
                                                    'fit' => 'crop',
                                                ], true),
                                                ['class' => 'img-fluid','alt' => $world1['article']['title']]
                                            );?>
                                        </div>
                                    </div>
                                    <div class="post-content">
                                        <div class="video-catagory"><a href="#"><?=$world1['category']['title'];?></a></div>
                                        <h2 class="entry-title">
                                            <?php echo Html::a(
                                                Html::encode($world1['article']['title']),
                                                ['view/index', 'slug'=>$world1['article']['slug']]
                                            ); ?>
                                        </h2>
                                    </div>
                                </div>
                                <div class="video-post-list">
                                    <ul>
                                        <?php foreach($data[2] as $k => $v):?>
											<li>
                                                <?php
                                                echo $this->renderFile($alias . '_item.php',
                                                    [
                                                        'width' => 102,
                                                        'height' => 100,
                                                        'type' => 'small',
                                                        'data' => $v,
                                                        'extraClass' => 'video-post',
														'renderMeta' => false,
														'catTitle' => '<div class="video-catagory"><a href="#">'.$v['category']['title'].'</a></div>',
                                                    ]);
                                                ?>
											</li>
                                        <?php endforeach;?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

					<?php endif;?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
					<?php if(!empty(($data[3]))): ?>
                    <div class="section">
                        <div class="row">
                            <?php foreach($data[3] as $k => $v):?>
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
                    <?php endif;?>
					<!-- Ads -->
                    <?php
                    // render right top blocks on layout
                    $adsFeaturedBlock = z()->dbHelper->getBlocksByPageRegion($this->context->page['id'], '3');
                    //        $this->render("_block", ['blocks' => $adsFeaturedBlock]);
                    if($adsFeaturedBlock){
                        // Only second ads text
                        $render = new \template\widgets\BlockRenderTemplateWidget();
                        foreach ($adsFeaturedBlock as $k => $block) {
                            if (!empty($block) && isset($block['type'])) {
                                try {
                                    $render->blockRender($block);
                                } catch (Exception $e) {
                                    echo "null";
                                    Yii::error($e->getMessage() , 'frontend');
                                }
                            }
                            break;
                        }
                    }
                    ?>
					<!-- End Ads -->
					<?php if(!empty($data[4])):?>
						<?php
						$dataProvider = new \yii\data\ArrayDataProvider([
							'allModels' => $data[4],
							'pagination' => [
								'pageSize' => 6,
							],
						]);
						?>
						<?php echo \yii\widgets\ListView::widget([
							'dataProvider' => $dataProvider,
							'pager' => [
								'hideOnSinglePage' => true,
							],
							'itemView' => '_item2',
							'layout' => "\n{items}",
							'itemOptions' => ['class' => 'col-md-6 col-lg-4'],
							'options' => ['class' => 'row']
						])?>
					<?php endif;?>
                </div>
            </div>
            <?php if(!empty($data[4])):?>
				<?php
					$pagination = $dataProvider->getPagination();
					if ($pagination === false || $dataProvider->getCount() <= 0) {
						echo '';
					}
					/* @var $class LinkPager */
					$pager = [];
					$class = ArrayHelper::remove($pager, 'class', LinkPager::class);
					$pager['pagination'] = $pagination;
					$pager['options'] = ['class'=> 'pagination-wrapper'];
					$pager['prevPageLabel'] = '<i class="fa fa-long-arrow-left"></i> Previous Page';
					$pager['nextPageLabel'] = 'Next Page <i class="fa fa-long-arrow-right"></i>';
//					$pager['view'] = $this->getView();
					echo $class::widget($pager);
				?>
			<?php endif;?>
<!--            <div class="pagination-wrapper">-->
<!--                <ul class="pagination">-->
<!--                    <li><a href="#" aria-label="Previous"><span aria-hidden="true"><i-->
<!--                                    class="fa fa-long-arrow-left"></i> Previous Page</span></a></li>-->
<!--                    <li><a href="#">1</a></li>-->
<!--                    <li><a href="#">2</a></li>-->
<!--                    <li class="active"><a href="#">3</a></li>-->
<!--                    <li><a href="#">4</a></li>-->
<!--                    <li><a href="#">5</a></li>-->
<!--                    <li><a href="#">6</a></li>-->
<!--                    <li><a href="#">7</a></li>-->
<!--                    <li><a href="#">8</a></li>-->
<!--                    <li><a href="#">9</a></li>-->
<!--                    <li><a href="#">10</a></li>-->
<!--                    <li><a href="#" aria-label="Next"><span aria-hidden="true">Next Page <i-->
<!--                                    class="fa fa-long-arrow-right"></i></span></a></li>-->
<!--                </ul>-->
<!--            </div>-->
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
                        <?php if(!empty($data[5])):?>
							<?php foreach($data[5] as $k => $v):?>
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