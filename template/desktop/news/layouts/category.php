<?php
use template\widgets\BlockRenderTemplateWidget;
use lib\single\ZyzHelpers;
if(isset($page['breadcrumbs'])){
	array_shift($page['breadcrumbs']);
}
?>
<?php //echo \zyz_external\counter\widgets\hitCounter\HitCounterWidget::widget([]);?>
<?php $this->beginContent('@template/desktop/news/layouts/_clear.php'); ?>
	<div id="main-wrapper" class="homepage">
        <?php $layout_asset = ZyzHelpers::publishAsset(Yii::getAlias('@asset/desktop/news')) ?>
        <?php //  echo $this->renderFile('@template/desktop/news/layouts/html/navigation.php',['layout_asset' => $layout_asset[1]]);?>
        <?php echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset[1]]); // Navigation?>
		<div class="container">
			<div class="page-breadcrumbs">
				<h1 class="section-title"><?=$page['title'];?></h1>
				<div class="world-nav cat-menu">
                    <?php echo \yii\widgets\Breadcrumbs::widget([
                        'tag' => 'ul',
                        'links' => isset($page['breadcrumbs']) ? $page['breadcrumbs'] : [],
                        'options' => ['class' => ['list-inline']]
                    ]) ?>
<!--					<ul class="list-inline">-->
<!--						<li class="active"><a href="#">Us</a></li>-->
<!--						<li><a href="#">Crime</a></li>-->
<!--						<li><a href="#">Local</a></li>-->
<!--						<li><a href="#">Offbet</a></li>-->
<!--						<li><a href="#">Openion</a></li>-->
<!--					</ul>-->
				</div>
			</div>

            <?php echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset[1]]); // Container?>
		</div>
        <?php echo $this->renderFile('@template/desktop/news/layouts/html/footer.php',['layout_asset' => $layout_asset[1]]);?>
	</div>
<?php $this->endContent(); ?>