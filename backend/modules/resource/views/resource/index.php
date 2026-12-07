<?php

declare(strict_types=1);

use backend\modules\resource\asset\ResourceAsset;
use yii\helpers\Json;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var bool $embed true when shown inside the article editor's dialog
 * @var string $type initial type filter
 * @var array<string,int> $limits bytes per category
 * @var string[] $extensions
 * @var int[] $sizes
 */

ResourceAsset::register($this);
$this->title = 'Resources';
$config = [
    'embed' => $embed,
    'type' => $type,
    'limits' => $limits,
    'extensions' => $extensions,
    'sizes' => $sizes,
    'csrf' => ['param' => Yii::$app->request->csrfParam, 'token' => Yii::$app->request->csrfToken],
    'urls' => [
        'list' => Url::to(['/rs/resource/list']),
        'upload' => Url::to(['/rs/resource/upload']),
        'update' => Url::to(['/rs/resource/update']),
        'crop' => Url::to(['/rs/resource/crop']),
        'delete' => Url::to(['/rs/resource/delete']),
    ],
];
?>
<div id="rs-app" class="rs-app<?= $embed ? ' rs-embed' : '' ?>">
    <script type="application/json" id="rs-config"><?= Json::htmlEncode($config) ?></script>

    <div class="rs-main">
        <form id="rs-filters" class="rs-filters" autocomplete="off">
            <input type="search" name="q" class="form-control" placeholder="Tìm theo tên, mô tả, alt…">
            <select name="type" class="form-select">
                <option value="all">Tất cả loại</option>
                <option value="image">Ảnh</option>
                <option value="video">Video</option>
                <option value="audio">Âm thanh</option>
                <option value="document">Tài liệu</option>
            </select>
            <select name="by" class="form-select">
                <option value="anyone">Mọi người</option>
                <option value="me">Của tôi</option>
            </select>
            <input type="date" name="date_from" class="form-control" title="Từ ngày">
            <input type="date" name="date_to" class="form-control" title="Đến ngày">
        </form>

        <div id="rs-drop" class="rs-drop" tabindex="0">
            <div class="rs-drop-title">Kéo thả file vào đây · dán ảnh bằng <kbd>Ctrl</kbd>+<kbd>V</kbd> · hoặc <button type="button" class="btn btn-link p-0 align-baseline" id="rs-pick">chọn file</button></div>
            <div class="rs-drop-hint" id="rs-hint"></div>
            <input type="file" id="rs-file" multiple hidden>
        </div>
        <div id="rs-queue" class="rs-queue"></div>

        <div id="rs-summary" class="rs-summary"></div>
        <div id="rs-grid" class="rs-grid"></div>
        <div id="rs-empty" class="rs-empty" hidden>Chưa có tài nguyên nào khớp.</div>
        <div id="rs-sentinel" class="rs-sentinel"></div>
    </div>

    <aside id="rs-detail" class="rs-detail" hidden></aside>

    <?php if ($embed): ?>
        <div class="rs-bar">
            <span id="rs-count">Chưa chọn mục nào</span>
            <label>Cỡ ảnh
                <select id="rs-size" class="form-select form-select-sm">
                    <option value="raw">Gốc</option>
                    <?php foreach ($sizes as $w): ?>
                        <option value="<?= (int)$w ?>"<?= $w === 626 ? ' selected' : '' ?>><?= (int)$w ?>px</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Căn
                <select id="rs-align" class="form-select form-select-sm">
                    <option value="center">Giữa</option>
                    <option value="left">Trái</option>
                    <option value="right">Phải</option>
                    <option value="none">Không</option>
                </select>
            </label>
            <label class="form-check-label"><input type="checkbox" id="rs-webp" class="form-check-input"> WebP</label>
            <button type="button" id="rs-insert" class="btn btn-success" disabled>Chèn vào bài</button>
        </div>
    <?php endif; ?>

    <div id="rs-crop" class="rs-modal" hidden>
        <div class="rs-modal-box">
            <div class="rs-modal-head"><strong>Cắt ảnh</strong><button type="button" class="btn-close" data-act="close" aria-label="Đóng"></button></div>
            <div class="rs-crop-stage"><img id="rs-crop-img" alt=""></div>
            <div class="rs-modal-tools">
                <div class="btn-group btn-group-sm" role="group" aria-label="Tỉ lệ">
                    <button type="button" class="btn btn-outline-secondary active" data-ratio="NaN">Tự do</button>
                    <button type="button" class="btn btn-outline-secondary" data-ratio="1">1:1</button>
                    <button type="button" class="btn btn-outline-secondary" data-ratio="1.3333333">4:3</button>
                    <button type="button" class="btn btn-outline-secondary" data-ratio="1.7777778">16:9</button>
                    <button type="button" class="btn btn-outline-secondary" data-ratio="1.5">3:2</button>
                </div>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-secondary" data-rotate="-90" title="Xoay trái">⟲</button>
                    <button type="button" class="btn btn-outline-secondary" data-rotate="90" title="Xoay phải">⟳</button>
                </div>
                <span class="rs-crop-info" id="rs-crop-info"></span>
                <span class="ms-auto"></span>
                <button type="button" class="btn btn-secondary" data-act="close">Hủy</button>
                <button type="button" class="btn btn-primary" id="rs-crop-save">Lưu thành ảnh mới</button>
            </div>
        </div>
    </div>
</div>
