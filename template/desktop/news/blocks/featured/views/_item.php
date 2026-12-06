<?php
use yii\bootstrap4\Html;
?>
<div class="post <?=$type?>-post <?php echo isset($extraClass) ? $extraClass  : ''; ?>">
    <div class="entry-header">
        <div class="entry-thumbnail">
            <?php echo Html::img(
                Yii::$app->glide->createSignedUrl([
                    'glide/index',
                    'path' => $data['article']['thumbnail_path'],
                    'w' => $width,
                    'h' => $height,
                    'fit' => 'crop',
                ], true),
                ['class' => 'img-fluid','alt' => $data['article']['title']]
            ) ?>
        </div>
    </div>
    <div class="post-content">
		<?php if(isset($renderMeta) && $renderMeta === false) :?>

		<?php else: ?>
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
		<?php endif;?>
        <?php echo (isset($catTitle)) ? $catTitle : ""; ?>
        <h2 class="entry-title">
            <?php echo Html::a(
                Html::encode($data['article']['title']),
                ['view/index', 'slug'=>$data['article']['slug']]
            ); ?>
        </h2>
    </div>
</div>