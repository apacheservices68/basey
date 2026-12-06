<?php use yii\bootstrap4\Html;?>
<div class="section">
    <div class="latest-news-wrapper">
        <h1 class="section-title">Latest News</h1>
        <div id="latest-news">
            <?php if(!empty($data[1])):?>
            <?php foreach($data[1] as $k => $vel2):  ?>
                <div class="post medium-post">
                    <div class="entry-header">
                        <div class="entry-thumbnail">
                            <?php echo Html::img(
                                Yii::$app->glide->createSignedUrl([
                                    'glide/index',
                                    'path' => $vel2['article']['thumbnail_path'],
                                    'w' => 255,
                                    'h' => 146,
                                    'fit' => 'crop',
                                ], true),
                                ['class' => 'img-fluid','alt' => $vel2['article']['title']]
                            );?>
                        </div>
                        <div class="catagory politics"><span><a href="#">Politics</a></span></div>
                    </div>
                    <div class="post-content">
                        <div class="entry-meta">
                            <ul class="list-inline">
                                <li class="publish-date"><a href="#"><i class="fa fa-clock-o"></i> Nov 5, 2018 </a>
                                </li>
                                <li class="views"><a href="#"><i class="fa fa-eye"></i>15k</a></li>
                                <li class="loves"><a href="#"><i class="fa fa-heart-o"></i>278</a></li>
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
            <?php endforeach;?>
            <?php endif;?>
        </div>

    </div>
</div>