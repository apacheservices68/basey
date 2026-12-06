<?php
use yii\bootstrap4\Html;
?>
<div class="post medium-post">
    <div class="entry-header">
        <div class="entry-thumbnail">
            <?php echo Html::img(
                Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $model['article']['thumbnail_path'],
                    'w' => 255,
                    'h' => 146,
                    'fit' => 'crop',
                ], true),
                ['class' => 'img-fluid','alt' => $model['article']['title']]
            ) ?>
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
                    <li class="comments"><i class="fa fa-comment-o"></i><a href="#">189</a>
                    </li>
                </ul>
            </div>
        <div class="video-catagory"><a href="#"><?=$model['category']['title']?></a></div>
        <h2 class="entry-title">
            <?php echo Html::a(
                Html::encode($model['article']['title']),
                ['view/index', 'slug'=>$model['article']['slug']]
            ); ?>
        </h2>
    </div>
</div>