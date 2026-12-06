<?php
# 12062026 Header, two columns (content + sidebar) and footer; every region is a drop zone in the page builder.
use template\widgets\BlockRenderTemplateWidget;

/** @var array $page */
$region = static fn (string $id): string => BlockRenderTemplateWidget::widget(['page' => $page, 'region' => $id]);
?>
<?php $this->beginContent('@template/desktop/family/layouts/_clear.php'); ?>
<header class="fm-header"><?= $region('0') ?></header>
<main class="container fm-main">
    <div class="row">
        <div class="col-lg-8 fm-content"><?= $region('1') ?></div>
        <aside class="col-lg-4 fm-sidebar"><?= $region('2') ?></aside>
    </div>
</main>
<footer class="fm-footer"><?= $region('3') ?></footer>
<?php $this->endContent(); ?>
