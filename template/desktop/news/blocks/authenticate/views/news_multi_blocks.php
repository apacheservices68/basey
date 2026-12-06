<?php
use yii\bootstrap4\Html;
$alias = Yii::getAlias('@template/desktop/news/blocks/featured/views/');
?>
<div class="section">
    <div class="row">
        <div class="col-md-8 col-lg-9">
            <div id="site-content">
                <div class="row">
                    <div class="col-lg-8 col-md-6 tr-sticky">
                        <div class="left-content theiaStickySidebar">
							<!--
							Block World
							-->
							<?php
							$world1 = array_shift($data[1]);
							?>
                            <div class="section world-news">
                                <h1 class="section-title title">Worlds</h1>
                                <div class="world-nav cat-menu">
                                    <ul class="list-inline">
                                        <li class="active"><a href="listing.html">Us</a></li>
                                        <li><a href="listing.html">Crime</a></li>
                                        <li><a href="listing.html">Local</a></li>
                                        <li><a href="listing.html">Offbet</a></li>
                                        <li><a href="listing.html">Openion</a></li>
                                        <li><a href="listing.html">See All</a></li>
                                    </ul>
                                </div>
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
							<!--
							End Block World
							-->
							<!--
							Start block technology
							-->
							<?php
                            $technology1 = array_shift($data[2]);
							?>
                            <div class="section technology-news">
                                <h1 class="section-title">Technology</h1>
                                <div class="cat-menu">
                                    <a href="#">See all</a>
                                </div>
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="post">
                                            <div class="entry-header">
                                                <div class="entry-thumbnail">
                                                    <?php echo Html::img(
                                                        Yii::$app->glide->createSignedUrl([
                                                            'glide/index',
                                                            'path' => $technology1['article']['thumbnail_path'],
                                                            'w' => 350,
                                                            'h' => 196,
                                                            'fit' => 'crop',
                                                        ], true),
                                                        ['class' => 'img-fluid','alt' => $technology1['article']['title']]
                                                    );?>
                                                </div>
                                            </div>
                                            <div class="post-content">
                                                <?php echo $this->renderFile('@template/desktop/news/blocks/featured/views/util.php',['data' => $world1]);?>
                                                <h2 class="entry-title">
                                                    <?php echo Html::a(
                                                        $technology1['article']['title'],
                                                        ['view/index', 'slug'=>$technology1['article']['slug']],
                                                        []
                                                    ); ?>
                                                </h2>
                                                <div class="entry-content">
                                                    <p>Text of the printing and typesetting industry orem Ipsum
                                                        has been the industry standard dummy text ever
                                                        since....</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <?php foreach($data[2] as $k => $v):?>
                                            <?php
                                            echo $this->renderFile($alias . '_item.php',
                                                [
                                                    'width' => 160,
                                                    'height' => 92,
                                                    'type' => 'small',
                                                    'data' => $v
                                                ]);
                                            ?>
										<?php endforeach;?>
                                    </div>
                                </div>
                            </div>
							<!--
							End block technology
							-->
                            <!-- Ads -->
                            <?php
                            // render right top blocks on layout
                            $adsFeaturedBlock = z()->dbHelper->getBlocksByPageRegion($this->context->page['id'], '3');
                            //        $this->render("_block", ['blocks' => $adsFeaturedBlock]);
                            if($adsFeaturedBlock){
                                // Only second ads text
                                $render = new \template\widgets\BlockRenderTemplateWidget();
                                foreach ($adsFeaturedBlock as $k => $block) {
                                	if($k != 1) continue;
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
							<!--
							Start gallery block
							-->
                            <?php if(!empty($data[3])): ?>
							<div class="section photo-gallery">
								<h1 class="section-title title">Photo Gallery</h1>
								<div class="cat-menu">
									<a href="#">See all</a>
								</div>
								<?php //var_dump($data[3]);die;?>
								<div id="photo-gallery" class="carousel slide carousel-fade post"
									 data-ride="carousel">
									<div class="carousel-inner">
										<?php $index= 0;?>

										<?php foreach($data[3] as $k => $v):?>
										<div class="carousel-item <?php echo $index == 0 ? 'active':'';?>">
											<a href="#">
                                                <?php echo Html::img(
                                                    Yii::$app->glide->createSignedUrl([
                                                        'glide/index',
                                                        'path' => $v['article']['thumbnail_path'],
                                                        'w' => 540,
														'h' => 308,
														'fit' => 'crop'
                                                    ], true),
                                                    ['class' => 'img-fluid']
                                                ) ?>
											</a>
											<h2>
                                                <?php echo Html::a(
                                                    Html::encode($v['article']['title']),
                                                    ['view/index', 'slug'=>$v['article']['slug']]
                                                ); ?>
											</h2>
										</div>
										<?php $index++;?>
										<?php endforeach;?>
									</div>
									<ol class="gallery-indicators carousel-indicators">
                                        <?php $index= 0;?>
                                        <?php foreach($data[3] as $k => $v):?>
										<li data-target="#photo-gallery" data-slide-to="<?=$index?>" class="<?php echo $index == 0 ? 'active':'';?>">
                                            <?php echo Html::img(
                                                Yii::$app->glide->createSignedUrl([
                                                    'glide/index',
                                                    'path' => $v['article']['thumbnail_path'],
                                                    'w' => 40,
													'h' => 40,
													'fit' => 'crop',
                                                ], true),
                                                ['class' => 'img-fluid']
                                            ) ?>
										</li>
										<?php $index++;?>
                                        <?php endforeach;?>
									</ol>
									<div class="gallery-turner">
										<a class="left-photo" href="#photo-gallery" role="button"
										   data-slide="prev"><i class="fa fa-angle-left"></i></a>
										<a class="right-photo" href="#photo-gallery" role="button"
										   data-slide="next"><i class="fa fa-angle-right"></i></a>
									</div>
								</div>
							</div>
							<?php endif;?>
							<!--
							End gallery block
							-->
							<!--
							Start block lifestyle
							-->
                            <?php if(!empty($data[4])): ?>
							<?php $data[4] = array_values($data[4]);?>
                            <div class="section lifestyle-section">
                                <h1 class="section-title">Life Style</h1>
                                <div class="cat-menu">
                                    <a href="listing-life-style.html">See all</a>
                                </div>
                                <div class="row">
                                    <?php $index = $step = 0;$arrWrapper  = ['<div class="col-lg-6">','</div>'];?>
                                    <?php for($j = 0 ; $j<count($data[4]); $j++):?>
									<?php
 										if($index%2 == 0){
 											if($j == 0){
                                                echo $arrWrapper[0];
											}else{
                                                echo $arrWrapper[1] . $arrWrapper[0];
											}
 											$index = 0;
										}
									?>
                                        <?php
                                        echo $this->renderFile($alias . '_item.php',
                                            [
                                                'width' => 255,
                                                'height' => 146,
                                                'type' => 'medium',
                                                'data' => $data[4][$j]
                                            ]);
                                        ?>

									<?php $index++;?>
									<?php echo $j == count($data[4])-1 ? '</div>': '';?>
									<?php endfor;?>
                                </div>
                            </div>
							<?php endif;?>
							<!--
							End block lifestyle
							-->
							<!--
							Start block health
							-->
                            <?php if(!empty($data[5])): ?>
							<?php $firstHealth = array_shift($data[5]);?>
                            <div class="section health-section">
                                <h1 class="section-title">Health</h1>
                                <div class="cat-menu">
                                    <a href="listing-life-style.html">See all</a>
                                </div>
                                <div class="health-feature">
                                    <div class="post">
                                        <div class="entry-header">
                                            <div class="entry-thumbnail">
                                                <?php echo Html::img(
                                                    Yii::$app->glide->createSignedUrl([
                                                        'glide/index',
                                                        'path' => $firstHealth['article']['thumbnail_path'],
                                                        'w' => 270,
                                                        'h' => 155,
                                                        'fit' => 'crop',
                                                    ], true),
                                                    ['class' => 'img-fluid','alt' => $firstHealth['article']['title']]
                                                ) ?>
                                            </div>
                                        </div>
                                        <div class="post-content">
                                            <?php echo $this->renderFile('@template/desktop/news/blocks/featured/views/util.php',['data' => $firstHealth]);?>
                                            <h2 class="entry-title">
                                                <?php echo Html::a(
                                                    Html::encode($firstHealth['article']['title']),
                                                    ['view/index', 'slug'=>$firstHealth['article']['slug']]
                                                ); ?>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                        <?php $index = $step = 0;$arrWrapper  = ['<div class="col-lg-6">','</div>'];?>
                                        <?php for($j = 0 ; $j<count($data[5]); $j++):?>
                                            <?php
                                            if($index%2 == 0){
                                                if($j == 0){
                                                    echo $arrWrapper[0];
                                                }else{
                                                    echo $arrWrapper[1] . $arrWrapper[0];
                                                }
                                                $index = 0;
                                            }
                                            ?>
											<?php
											echo $this->renderFile($alias . '_item.php',
												[
														'width' => 95,
														'height' => 95,
														'type' => 'small',
														'data' => $data[5][$j]
												]);
											?>
                                            <?php $index++;?>
                                            <?php echo $j == count($data[5])-1 ? '</div>': '';?>
                                        <?php endfor;?>
                                </div>
                            </div>
							<?php endif;?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 tr-sticky">
                        <div class="middle-content theiaStickySidebar">
                            <div class="section sports-section">
                                <h1 class="section-title title">Sports</h1>
                                <div class="cat-menu">
                                    <a href="listing-sports.html">See all</a>
                                </div>
                                <div class="football-result post">
                                    <div class="featured-result">
                                        <h2 class="league-name">Premier League</h2>
                                        <div class="row">
                                            <div class="col-4">
                                                <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/league1.png"
                                                     alt="Image"/>
                                                <span class="match-result">3</span>
                                            </div>
                                            <div class="col-4">
                                                <span class="verses">VS</span>
                                                <span class="match-time">90:00</span>
                                            </div>
                                            <div class="col-4">
                                                <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/league2.png"
                                                     alt="Image"/>
                                                <span class="match-result">0</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="league-result">
                                        <ul>
                                            <li>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/team1.png"
                                                             alt="Image"/>
                                                        <span class="team-name">Bra</span>
                                                    </div>
                                                    <div class="col-4">
                                                        <span class="match-result">3-2</span>
                                                    </div>
                                                    <div class="col-4">
                                                        <span class="team-name">Arg</span>
                                                        <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/team2.png"
                                                             alt="Image"/>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/team2.png"
                                                             alt="Image"/>
                                                        <span class="team-name">Arg</span>
                                                    </div>
                                                    <div class="col-4">
                                                        <span class="match-result">5-4</span>
                                                    </div>
                                                    <div class="col-4">
                                                        <span class="team-name">Bra</span>
                                                        <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/team1.png"
                                                             alt="Image"/>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/team1.png"
                                                             alt="Image"/>
                                                        <span class="team-name">Bra</span>
                                                    </div>
                                                    <div class="col-4">
                                                        <span class="match-result">1-2</span>
                                                    </div>
                                                    <div class="col-4">
                                                        <span class="team-name">Arg</span>
                                                        <img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/team2.png"
                                                             alt="Image"/>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <?php foreach($data[6] as $k => $v):?>
									<?php
									echo $this->renderFile($alias . '_item.php',
										[
											'width' => 255,
											'height' => 148,
											'type' => 'medium',
											'data' => $v
										]);
									?>
								<?php endforeach;?>
                            </div>
							<!-- Ads -->
                            <?php
                            // render right top blocks on layout
                            $adsFeaturedBlock = z()->dbHelper->getBlocksByPageRegion($this->context->page['id'], '3');
                            //        $this->render("_block", ['blocks' => $adsFeaturedBlock]);
                            if($adsFeaturedBlock){
                                // Only second ads text
                                $render = new \template\widgets\BlockRenderTemplateWidget();
                                foreach ($adsFeaturedBlock as $k => $block) {
                                    if($k != 2) continue;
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
                            <div class="section video-section">
                                <h1 class="section-title title">Watch Video</h1>
                                <div class="cat-menu">
                                    <a href="listing.html">See all</a>
                                </div>
                                <div class="post video-post medium-post">
                                    <div class="entry-header">
                                        <div class="entry-thumbnail embed-responsive embed-responsive-16by9">
                                            <iframe class="embed-responsive-item"
                                                    src="https://www.youtube.com/embed/-WlqrkXImsk"
                                                    allowfullscreen></iframe>
                                        </div>
                                    </div>
                                    <div class="post-content">
                                        <div class="video-catagory"><a href="#">World</a></div>
                                        <h2 class="entry-title">
                                            <a href="news-details.html">Our closest relatives aren't fans of
                                                daylight saving time</a>
                                        </h2>
                                    </div>
                                </div>
                                <div class="video-post-list">
                                    <ul>
                                        <li>
                                            <div class="post video-post small-post">
                                                <div class="entry-header">
                                                    <div class="entry-thumbnail embed-responsive embed-responsive-16by9">
                                                        <iframe class="embed-responsive-item"
                                                                src="https://www.youtube.com/embed/-WlqrkXImsk"
                                                                allowfullscreen></iframe>
                                                    </div>
                                                </div>
                                                <div class="post-content">
                                                    <div class="video-catagory"><a href="#">World</a></div>
                                                    <h2 class="entry-title">
                                                        <a href="news-details.html">Our closest relatives aren't
                                                            fans of daylight saving time</a>
                                                    </h2>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="post video-post small-post">
                                                <div class="entry-header">
                                                    <div class="entry-thumbnail embed-responsive embed-responsive-16by9">
                                                        <iframe class="embed-responsive-item"
                                                                src="https://www.youtube.com/embed/-WlqrkXImsk"
                                                                allowfullscreen></iframe>
                                                    </div>
                                                </div>
                                                <div class="post-content">
                                                    <div class="video-catagory"><a href="#">Business</a></div>
                                                    <h2 class="entry-title">
                                                        <a href="news-details.html">3 students arrested after
                                                            body-slamming principal</a>
                                                    </h2>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="post video-post small-post">
                                                <div class="entry-header">
                                                    <div class="entry-thumbnail embed-responsive embed-responsive-16by9">
                                                        <iframe class="embed-responsive-item"
                                                                src="https://www.youtube.com/embed/-WlqrkXImsk"
                                                                allowfullscreen></iframe>
                                                    </div>
                                                </div>
                                                <div class="post-content">
                                                    <div class="video-catagory"><a href="#">World</a></div>
                                                    <h2 class="entry-title">
                                                        <a href="news-details.html">Our closest relatives aren't
                                                            fans of daylight saving time</a>
                                                    </h2>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="section business-section">
                                <h1 class="section-title">Business</h1>
                                <div class="cat-menu">
                                    <a href="listing.html">See all</a>
                                </div>
                                <div class="post medium-post">
                                    <div class="entry-header">
                                        <div class="entry-thumbnail">
                                            <img class="img-fluid" src="<?php echo $layout_asset;?>/images/post/business/4.jpg"
                                                 alt="Image"/>
                                        </div>
                                    </div>
                                    <div class="post-content">
                                        <div class="entry-meta">
                                            <ul class="list-inline">
                                                <li class="publish-date"><a href="#"><i
                                                            class="fa fa-clock-o"></i> Nov 15, 2018 </a></li>
                                                <li class="views"><a href="#"><i class="fa fa-eye"></i>15k</a>
                                                </li>
                                                <li class="loves"><a href="#"><i
                                                            class="fa fa-heart-o"></i>278</a></li>
                                            </ul>
                                        </div>
                                        <h2 class="entry-title">
                                            <a href="news-details.html">We are seeing the effects of the minimum
                                                wage san francisco</a>
                                        </h2>
                                    </div>
                                </div>
                                <div class="stock-exchange text-center">
                                    <div class="stock-exchange-zone">
                                        <a href="#"><img class="img-fluid" src="<?php echo $layout_asset;?>/images/gallery/stock.png"
                                                         alt="Image"/></a>
                                    </div>
                                    <div class="stock-header">
                                        <div class="row">
                                            <div class="col-4">Name</div>
                                            <div class="col-4">Price</div>
                                            <div class="col-4">%+/-</div>
                                        </div>
                                    </div>
                                    <div class="stock-reports">
                                        <div class="com-details">
                                            <div class="row">
                                                <div class="col-4 com-name">BP</div>
                                                <div class="col-4 current-price">388.65</div>
                                                <div class="col-4 current-result">+0.58 <i
                                                        class="fa fa-caret-up"></i></div>
                                            </div>
                                        </div>
                                        <div class="com-details">
                                            <div class="row">
                                                <div class="col-4 com-name">Royal Ba...</div>
                                                <div class="col-4 current-price">318.25</div>
                                                <div class="col-4 current-result">+0.32 <i
                                                        class="fa fa-caret-up"></i></div>
                                            </div>
                                        </div>
                                        <div class="com-details">
                                            <div class="row">
                                                <div class="col-4 com-name">Inmarsat</div>
                                                <div class="col-4 current-price">214.19</div>
                                                <div class="col-4 current-result">-0.43 <i
                                                        class="fa fa-caret-down"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-3 tr-sticky">
            <div id="sitebar" class="theiaStickySidebar">
                <div class="widget follow-us">
                    <h1 class="section-title title">Follow Us</h1>
                    <ul class="list-inline social-icons">
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        <li><a href="#"><i class="fa fa-youtube"></i></a></li>
                    </ul>
                </div>
				<!-- Ads -->
                <?php
                // render right top blocks on layout
                $adsFeaturedBlock = z()->dbHelper->getBlocksByPageRegion($this->context->page['id'], '3');
                //        $this->render("_block", ['blocks' => $adsFeaturedBlock]);
                if($adsFeaturedBlock){
                    // Only second ads text
                    $render = new \template\widgets\BlockRenderTemplateWidget();
                    foreach ($adsFeaturedBlock as $k => $block) {
                        if($k != 3) continue;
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
                <div class="widget">
                    <h1 class="section-title title">This is Rising!</h1>
                    <ul class="post-list">
                        <?php foreach($data[7] as $k => $v):?>
                        <li>
                            <div class="post small-post">
                                <div class="entry-header">
                                    <div class="entry-thumbnail">
                                        <?php echo Html::img(
                                            Yii::$app->glide->createSignedUrl([
                                                'glide/index',
                                                'path' => $v['article']['thumbnail_path'],
                                                'w' => 82,
                                                'h' => 82,
                                                'fit' => 'crop',
                                            ], true),
                                            ['class' => 'img-fluid','alt' => $v['article']['title']]
                                        ) ?>
                                    </div>
                                </div>
                                <div class="post-content">
                                    <div class="video-catagory"><a href="#"><?=$v['category']['title'];?></a></div>
                                    <h2 class="entry-title">
                                        <?php echo Html::a(
                                            Html::encode($v['article']['title']),
                                            ['view/index', 'slug'=>$v['article']['slug']]
                                        ); ?>
                                    </h2>
                                </div>
                            </div>
                        </li>
						<?php endforeach;?>
                    </ul>
                </div>
				<!-- Ads -->
                <?php
                // render right top blocks on layout
                $adsFeaturedBlock = z()->dbHelper->getBlocksByPageRegion($this->context->page['id'], '3');
                //        $this->render("_block", ['blocks' => $adsFeaturedBlock]);
                if($adsFeaturedBlock){
                    // Only second ads text
                    $render = new \template\widgets\BlockRenderTemplateWidget();
                    foreach ($adsFeaturedBlock as $k => $block) {
                        if($k != 4) continue;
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
                <div class="widget weather-widget">
                    <div id="weather-widget">
						<span class="weather-icon">
							<img src="<?php echo $layout_asset;?>/images/others/weather.png" alt="Icon" class="img-fluid">
						</span>
                        <span class="temp"></span>
                        <span class="weather-humidity">87%</span>
                        <span class="weather-wind">3.6 MPH</span>
                    </div>
                </div>
                <div class="widget meta-widget">
                    <h1 class="section-title title">Widget</h1>
                    <div class="meta-tab">
                        <ul class="nav nav-tabs nav-justified" role="tablist">
                            <li role="presentation"><a href="#author" data-toggle="tab"><i
                                        class="fa fa-user"></i>Authors</a></li>
                            <li role="presentation" class="active"><a href="#comment" data-toggle="tab"><i
                                        class="fa fa-comment-o"></i>Comments</a></li>
                            <li role="presentation"><a href="#tag" data-toggle="tab"><i class="fa fa-inbox"></i>Tag</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane" id="author">
                                <ul class="authors-post">
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">Jhon Due,</a></li>
                                                        <li class="publish-date"><a href="#">Dec 11, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">Matt Cloey</a></li>
                                                        <li class="publish-date"><a href="#">Dec 15, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">KOlony Wispe</a>
                                                        </li>
                                                        <li class="publish-date"><a href="#">Nov 25, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">Matt Cloey</a>,</li>
                                                        <li class="publish-date"><a href="#">Nov 5, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">Mike Tinson</a>,
                                                        </li>
                                                        <li class="publish-date"><a href="#">Nov 18, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div role="tabpanel" class="tab-pane active show" id="comment">
                                <ul class="comment-list">
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">Matt Cloey ,</a>
                                                        </li>
                                                        <li class="publish-date"><a href="#">Dec 15, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">Jhon Due ,</a></li>
                                                        <li class="publish-date"><a href="#">Dec 11, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">KOlony Wispe ,</a>
                                                        </li>
                                                        <li class="publish-date"><a href="#">Nov 25, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">KOlony Wispe</a>
                                                        </li>
                                                        <li class="publish-date"><a href="#">Nov 25, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="post small-post">
                                            <div class="post-content">
                                                <div class="entry-meta">
                                                    <ul class="list-inline">
                                                        <li class="post-author"><a href="#">Mike Tinson ,</a>
                                                        </li>
                                                        <li class="publish-date"><a href="#">Nov 18, 2018 </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <h2 class="entry-title">
                                                    <a href="news-details.html">3 students arrested after
                                                        body-slamming principal</a>
                                                </h2>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div role="tabpanel" class="tab-pane" id="tag">
                                <ul class="list-inline tag-cloud">
                                    <li><a href="#">Business</a>,</li>
                                    <li><a href="#">Creative</a>,</li>
                                    <li><a href="#">Marketing</a>,</li>
                                    <li><a href="#">Bloging</a>,</li>
                                    <li><a href="#">Science</a>,</li>
                                    <li><a href="#">Multipurpose</a>,</li>
                                    <li><a href="#">Graphics</a>,</li>
                                    <li><a href="#">Art</a>,</li>
                                    <li><a href="#">Politics</a>,</li>
                                    <li><a href="#">News</a>,</li>
                                    <li><a href="#">Sports</a>,</li>
                                    <li><a href="#">World</a>,</li>
                                    <li><a href="#">Lifestyle</a>,</li>
                                    <li><a href="#">Health</a>,</li>
                                    <li><a href="#">Environment</a>,</li>
                                    <li><a href="#">Entertainment</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>