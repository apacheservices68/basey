<?php
# 12082026 Static shell; arrangement.js fills it from the JSON actions.
use backend\modules\pb\assets\ArrangementAsset;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var array $layouts
 */
ArrangementAsset::register($this);
$this->title = 'Xếp trang';
$config = [
    'layouts' => (object)$layouts,
    'pageUrl' => Url::to(['page']),
    'articlesUrl' => Url::to(['articles']),
    'saveUrl' => Url::to(['save']),
];
?>
<div id="arrangement" data-config="<?= Html::encode(Json::encode($config)) ?>">
    <?php if (!$layouts): ?>
        <div class="alert alert-info">Chưa có page nào có block đổ bài viết để xếp.</div>
    <?php else: ?>
        <div class="arr-toolbar">
            <span>Layout: <strong data-role="layout-name"></strong></span>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-role="change-layout">Đổi</button>
            <label class="arr-page">Page: <select class="form-select form-select-sm" data-role="page"></select></label>
        </div>

        <div class="arr-board">
            <aside class="arr-articles">
                <select class="form-select form-select-sm" data-role="term" aria-label="Chuyên mục"></select>
                <input type="search" class="form-control form-control-sm" data-role="search" placeholder="Tìm theo tiêu đề">
                <ul data-role="articles"></ul>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-role="more" hidden>Tải thêm</button>
            </aside>
            <section class="arr-stage">
                <div class="alert alert-warning" data-role="notice" hidden></div>
                <div class="arr-canvas" data-role="canvas">
                    <iframe data-role="preview" title="Xem trước trang" scrolling="no" sandbox="allow-scripts allow-same-origin"></iframe>
                    <div data-role="overlay"></div>
                </div>
            </section>
        </div>

        <div class="arr-footer">
            <span data-role="status" role="status"></span>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-role="undo" disabled>Hoàn tác</button>
            <button type="button" class="btn btn-sm btn-primary" data-role="save" disabled>Lưu &amp; xuất bản</button>
        </div>

        <dialog data-role="dialog">
            <h5>Xếp trang: chọn layout</h5>
            <div class="arr-layouts">
                <?php foreach ($layouts as $id => $layout): ?>
                    <button type="button" data-layout="<?= Html::encode($id) ?>">
                        <span class="arr-thumb" aria-hidden="true"><i></i><i></i><i></i></span>
                        <strong><?= Html::encode($layout['name']) ?></strong>
                        <small><?= count($layout['pages']) ?> page</small>
                    </button>
                <?php endforeach ?>
            </div>
        </dialog>
    <?php endif ?>
</div>
