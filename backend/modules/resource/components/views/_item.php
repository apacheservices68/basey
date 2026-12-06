<?php
use yii\helpers\Html;
use backend\modules\resource\config\Constant;

$taxonomy = q()->get('taxonomy', '1');
echo Html::beginTag('div', ['class' => 'item', 'data-id' => $model->id]);
if ($model->type == 'image') {
    echo Html::beginTag('div', ['class' => 'thumbnail']);
    echo Html::beginTag('div', ['class' => 'image', 'style'=>'']);
    echo Html::beginTag('a', ['class' => 'd-flex align-items-center justify-content-center', 'href'=>'javascript:;']);
    echo Html::img(env('RESOURCE_URL') .'/'.excl(Constant::getAlias($taxonomy)).'/r/' . $model->path, ['class'=>'img-thumbnail']);
    echo Html::endTag('a');
    echo Html::endTag('div');
    echo Html::endTag('div');
} else {
    switch($model->type) {
        case "video":
            $type = "fa fa-camera fa-10x";
            break;

        case "audio":
            $type = "fa fa-headphones fa-10x";
            break;

        default:
            $type = "far fa-file-alt fa-10x";
            break;
    }
    echo Html::beginTag('div', ['class' => 'thumbnail', 'style'=>'']);
    echo Html::beginTag('div', ['class' => 'image', 'style'=>'style="height:130px;opacity: 0.8;"']);
    echo Html::beginTag('a', ['class' => 'd-flex align-items-center justify-content-center']);
//    echo Html::img('/img/'.$type, ['class'=>'']);
    echo Html::beginTag('i', ['class' => $type]);
    echo Html::endTag('i');
    echo Html::endTag('a');
//    echo Html::tag('span', $model->name, ['class' => 'file-name']);
    echo Html::endTag('div');
    echo Html::endTag('div');
}
echo Html::tag('div', Html::tag('i', '', ['class' => 'icon-ok icon-white fa fa-check']), ['class' => 'checked']);
echo Html::endTag('div');
?>

