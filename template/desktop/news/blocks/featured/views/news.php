<?php use yii\bootstrap4\Html; ?>
<div class="section">
    <div class="row">
        <div class="site-content col-lg-9">
            <div class="row">
                <div class="col-md-8">
                    <div id="home-slider">
					<!-- Veldet 1 -->
						<?php if(!empty($data['carousel'])): ?>
						<?php foreach($data['carousel'] as $key => $item):?>
							<?=Html::beginTag('div', ['class' => 'post feature-post']);?>
								<?=Html::beginTag('div', ['class' => 'entry-header']);?>
									<?=Html::beginTag('div', ['class' => 'entry-thumbnail']);?>

										<?=Html::img(Yii::$app->glide->createSignedUrl([
                                    'glide/index',
                                    'path' => str_replace(env('RESOURCE_URL').'/'.env('RESOURCE_ALIAS_PREFIX').'/' , '' , $item['image_url']),
                                    'w' => 540,
                                    'h' => 330,
                                    'fit' => 'crop',
                                ], true),['class' => 'img-fluid','alt' => $item['caption']]);?>
									<?=Html::endTag('div')?>
									<?=Html::beginTag('div', ['class' => 'catagory world']);?>
										<a href="#">World</a>
									<?=Html::endTag('div')?>
								<?=Html::endTag('div')?>
                                <?=Html::beginTag('div', ['class' => 'post-content']);?>
									<?=Html::beginTag('div', ['class' => 'entry-meta']);?>
										<?=Html::beginTag('ul', ['class' => 'list-inline']);?>
											<li class="publish-date"><i class="fa fa-clock-o"></i><a href="#"> Nov
													1, 2018 </a></li>
											<li class="views"><i class="fa fa-eye"></i><a href="#">15k</a></li>
											<li class="loves"><i class="fa fa-heart-o"></i><a href="#">278</a></li>
											<li class="comments"><i class="fa fa-comment-o"></i><a href="#">189</a>
											</li>
										<?=Html::endTag('ul')?>
									<?=Html::endTag('div')?>
                                	<?=Html::beginTag('h2', ['class' => 'entry-title']);?>
										<?=Html::a($item['caption'], $item['url'], ['target' => '_blank']);?>
                                	<?=Html::endTag('h2')?>
                                <?=Html::endTag('div')?>
							<?=Html::endTag('div')?>
						<?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
				<!--Veldet 2-->
				<?php if(!empty($data[1])): ?>
				<?php $vel2 = array_shift($data[1]);?>
					<div class="col-md-4">
						<div class="post feature-post">
							<div class="entry-header">
								<div class="entry-thumbnail" >
                                    <?php echo Html::img(
                                        Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $vel2['article']['thumbnail_path'],
											'w' => 255,
											'h' => 330,
											'fit' => 'crop',
                                        ], true),
                                        ['class' => 'img-fluid']
                                    );?>
                                    <?php //Html::img($vel2['article']['thumbnail_base_url'].'/'.$vel2['article']['thumbnail_path'],['class' => 'img-fluid','style' => 'width:100%;height:100%;','alt' => $item['caption']]);?>
								</div>
								<div class="catagory health"><span><a href="#">Health</a></span></div>
							</div>
							<div class="post-content">
								<div class="entry-meta">
									<ul class="list-inline">
										<li class="publish-date"><i class="fa fa-clock-o"></i><a href="#"> Nov 7,
												2018 </a></li>
										<li class="views"><i class="fa fa-eye"></i><a href="#">15k</a></li>
										<li class="loves"><i class="fa fa-heart-o"></i><a href="#">278</a></li>
									</ul>
								</div>
								<h2 class="entry-title">
                                    <?php echo Html::a(
                                        Html::encode($vel2['article']['title']),
                                        ['view/index', 'slug'=>$vel2['article']['slug']],
                                        []
                                    ); ?>
								</h2>
							</div>
						</div>
					</div>
				<?php endif;?>
            </div>
            <div class="row">
                <?php if(!empty($data[3])): ?>
					<?php foreach($data[3] as $k => $vel2):  ?>
                	<div class="col-md-4">
						<div class="post feature-post">
							<div class="entry-header">
								<div class="entry-thumbnail">
                                    <?php echo Html::img(
                                        Yii::$app->glide->createSignedUrl([
                                            'glide/index',
                                            'path' => $vel2['article']['thumbnail_path'],
                                            'w' => 254,
                                            'h' => 212,
                                            'fit' => 'crop',
                                        ], true),
                                        ['class' => 'img-fluid','alt' => $item['caption']]
                                    );?>
								</div>
								<div class="catagory technology"><span><a href="#">Technology</a></span></div>
							</div>
							<div class="post-content">
								<div class="entry-meta">
									<ul class="list-inline">
										<li class="publish-date"><i class="fa fa-clock-o"></i><a href="#"> Nov 2,
												2018 </a></li>
										<li class="views"><i class="fa fa-eye"></i><a href="#">15k</a></li>
										<li class="loves"><i class="fa fa-heart-o"></i><a href="#">278</a></li>
									</ul>
								</div>
								<h2 class="entry-title">
									<?php echo Html::a(
										\yii\helpers\StringHelper::truncateWords(Html::encode($vel2['article']['title']) , 10),
										['view/index', 'slug'=>$vel2['article']['slug']],
										[]
									); ?>
								</h2>
							</div>
						</div>
					</div>
					<?php
						if($k == 2)
							break;
						?>
					<?php endforeach;?>
				<?php endif;?>
            </div>
        </div>
        <?php
        // render right top blocks on layout
        $adsFeaturedBlock = z()->dbHelper->getBlocksByPageRegion($this->context->page['id'], '3');
//        $this->render("_block", ['blocks' => $adsFeaturedBlock]);
		if($adsFeaturedBlock){
			// Only first ads text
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
        <?php
//        if( isset($event_blocks) && !empty($event_blocks) ){
//            $render = new \template\widgets\BlockRenderTemplateWidget();
//            foreach ($event_blocks as $k => $block) {
//                if (!empty($block) && isset($block['type'])) {
//                    $render->blockRender($block);
//                }
//            }
//        }
        ?>
    </div>
</div>