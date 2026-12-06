<?php

use common\models\Term;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model Term */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Term', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="taxonomy-view">

    <p>
        <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-raised btn-primary']) ?>
        <?php echo Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-raised btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php try {
        echo DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'name',
                'description:ntext',
                'slug',
                'order',
                'status',
                'parent',
                'taxonomy_id',
                'created_at:datetime',
                'updated_at:datetime',
            ],
        ]);
    } catch (Exception $e) {
    } ?>

    <h5 class="mt-4"><?php echo t('backend', 'Blocks using this term') ?></h5>
    <table class="table table-sm table-bordered">
        <thead><tr><th><?php echo t('backend', 'Block') ?></th><th><?php echo t('backend', 'Type') ?></th><th><?php echo t('backend', 'Pages') ?></th></tr></thead>
        <tbody>
        <?php foreach ($blocks as $row): ?>
            <tr>
                <td><?php echo Html::a(Html::encode($row['block']->name), ['/pb/block/update', 'id' => $row['block']->id]) ?></td>
                <td><?php echo Html::encode($row['block']->type) ?></td>
                <td><?php echo $row['pages'] === [] ? '<span class="text-muted">' . t('backend', 'not placed on any page') . '</span>'
                    : implode(', ', array_map(static fn($p): string => Html::a(Html::encode($p->name), ['/pb/page/update', 'id' => $p->id]), $row['pages'])) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($blocks === []): ?>
            <tr><td colspan="3" class="text-muted"><?php echo t('backend', 'No block references this term.') ?></td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <h5 class="mt-4"><?php echo t('backend', 'Pages named after this term') ?></h5>
    <p class="text-muted small"><?php echo t('backend', 'Convention: page slug = app slug + "-" + term slug.') ?></p>
    <ul>
        <?php foreach ($pages as $p): ?>
            <li><?php echo Html::a(Html::encode($p->name) . ' (' . Html::encode($p->slug) . ')', ['/pb/page/update', 'id' => $p->id]) ?></li>
        <?php endforeach; ?>
        <?php if ($pages === []): ?><li class="text-muted"><?php echo t('backend', 'None.') ?></li><?php endif; ?>
    </ul>
</div>
