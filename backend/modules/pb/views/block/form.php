<?php

declare(strict_types=1);

use backend\modules\pb\assets\PageBuilderAsset;
use backend\modules\pb\models\pb\Block;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Json;

/**
 * @var yii\web\View $this
 * @var Block $model
 * @var object $block_model type specific model (params, validate, hooks)
 * @var string $block_path alias of the block folder that holds *_block_input.php
 * @var string $layout
 * @var string $tab settings|revisions|usage
 * @var array $revisions
 * @var array $placements
 * @var backend\modules\pb\services\LayoutCatalog $layouts
 */
PageBuilderAsset::register($this);
$embed = (bool)Yii::$app->request->get('embed');
$saved = Yii::$app->request->get('saved');
$this->title = $model->isNewRecord ? t('backend', 'Add new Block') : t('backend', 'Update Block') . ': ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => t('backend', 'Block library'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$tabs = ['settings' => t('backend', 'Settings'), 'revisions' => t('backend', 'Revisions'), 'usage' => t('backend', 'Used on')];
?>
<?php if ($embed && $saved): ?>
    <?php $message = ['source' => 'pb-block', 'type' => 'saved', 'created' => $saved === 'created', 'block' => ['id' => (int)$model->id, 'name' => $model->name, 'type' => $model->type]]; ?>
    <script>window.parent.postMessage(<?= Json::htmlEncode($message) ?>, window.location.origin);</script>
<?php endif; ?>
<div class="block-form container-fluid pt-2">
    <?php if (!$model->isNewRecord && !$embed): ?>
        <ul class="nav nav-tabs mb-3">
            <?php foreach ($tabs as $key => $label): ?>
                <li class="nav-item"><?= Html::a(Html::encode($label), ['update', 'id' => $model->id, 'tab' => $key, 'layout' => $layout], ['class' => 'nav-link' . ($tab === $key ? ' active' : '')]) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($tab === 'settings'): ?>
        <?php $form = ActiveForm::begin(['id' => 'block-form', 'enableAjaxValidation' => false]); ?>
        <?= $form->errorSummary($model) ?>
        <?= Html::activeHiddenInput($model, 'type') ?>
        <?= $form->field($model, 'name')->textInput() ?>
        <?php
        $typeName = str_contains((string)$model->type, '.') ? substr((string)$model->type, strrpos((string)$model->type, '.') + 1) : (string)$model->type;
        echo $this->renderFile(Yii::getAlias($block_path . '/' . $typeName . '_block_input.php'), ['model' => $model, 'block_model' => $block_model, 'form' => $form]);
        ?>
        <div class="mt-3">
            <?= Html::submitButton(t('backend', 'Save'), ['class' => 'btn btn-success']) ?>
            <?php if ($embed): ?>
                <button type="button" class="btn btn-outline-secondary" id="pb-embed-cancel"><?= t('backend', 'Cancel') ?></button>
            <?php else: ?>
                <?= Html::a(t('backend', 'Back to library'), ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?php endif; ?>
        </div>
        <?php ActiveForm::end(); ?>

    <?php elseif ($tab === 'revisions'): ?>
        <table class="table table-sm table-bordered">
            <thead><tr><th>#</th><th><?= t('backend', 'Name') ?></th><th><?= t('backend', 'Saved') ?></th><th><?= t('backend', 'Params') ?></th><th></th></tr></thead>
            <tbody>
            <?php foreach ($revisions as $rev): ?>
                <tr>
                    <td><?= (int)$rev->version ?></td>
                    <td><?= Html::encode($rev->name) ?></td>
                    <td><?= Yii::$app->formatter->asDatetime((int)$rev->created_at) ?></td>
                    <td><details><summary><?= t('backend', 'Show') ?></summary>
                        <pre class="mb-0 small"><?= Html::encode(json_encode(json_decode($rev->params, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?></pre></details></td>
                    <td><?= Html::a(t('backend', 'Restore'), ['restore', 'id' => $model->id, 'revision' => $rev->id], [
                        'class' => 'btn btn-sm btn-outline-primary', 'data-method' => 'post',
                        'data-confirm' => t('backend', 'Restore this version? A new revision is created.'),
                    ]) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($revisions === []): ?><tr><td colspan="5" class="text-muted"><?= t('backend', 'No revisions yet.') ?></td></tr><?php endif; ?>
            </tbody>
        </table>

    <?php else: ?>
        <table class="table table-sm table-bordered">
            <thead><tr><th><?= t('backend', 'Page') ?></th><th><?= t('backend', 'Region') ?></th><th><?= t('backend', 'Order') ?></th><th><?= t('backend', 'Status') ?></th></tr></thead>
            <tbody>
            <?php foreach ($placements as $row): ?>
                <tr>
                    <td><?= $row->page ? Html::a(Html::encode($row->page->name), ['page/update', 'id' => $row->page_id]) : '#' . (int)$row->page_id ?></td>
                    <td><?= Html::encode($row->page ? $layouts->regionLabel((string)$row->page->layout, (int)$row->region) : '#' . (int)$row->region) ?></td>
                    <td><?= (int)$row->block_order ?></td>
                    <td><?= (int)$row->status === 1 ? t('backend', 'Enabled') : t('backend', 'Disabled') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($placements === []): ?><tr><td colspan="4" class="text-muted"><?= t('backend', 'This block is not used by any page.') ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
