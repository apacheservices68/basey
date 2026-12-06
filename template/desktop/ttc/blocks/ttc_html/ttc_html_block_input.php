<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 16:32
 */
use yii\helpers\Html;
use common\models\pageblock\Block;
?>

<div name="div-block-content-<?php echo $block_model->id;?>">

    <div class="row">
        <div class="col-sm-2">
            <?= Html::label(Block::getLabel($block_model, 'html'), ['for' => 'pagedynamic-html'])?>
        </div>
        <div class="col-sm-10">
            <div class="form-group field-display_type_option has-success">
                <?= Html::radioList('Block[html]', $block_model->html, [
                    'header' => 'header',
                    'feature_1_top' => 'feature_1_top',
                    'feature_1_tag' => 'feature_1_tag',
                    'feature_1_title' => 'feature_1_title',
                    'feature_1_hot' => 'feature_1_hot',
                    'left_index' => 'left_index',
                    'right_index' => 'right_index',
                    'left' => 'left',
                    'right' => 'right',
                    'main' => 'main',
                    'footer' => 'footer',
                    'hightlight' => 'hightlight',
                    'hightlight_media' => 'hightlight_media',
                    'left_bar' => 'left_bar',
                    'list_news' => 'list_news',
                    'sidebar_biemhoa' => 'sidebar_biemhoa',
                    'mostview_video' => 'mostview_video',
                    'list_video_cate' => 'list_video_cate',
                    'detail_title' => 'detail_title',
                    'detail_content' => 'detail_content',
                    'detail_main' => 'detail_main',
                    'detail_sidebar' => 'detail_sidebar',
                    'left_profile' => 'left_profile',
                    'right_banner' => 'right_banner',
                    'profile_main_content' => 'profile_main_content',
                    'profile_main_rightbar' => 'profile_main_rightbar'
                ]) ?>
                <div class="help-block"></div>
            </div>
        </div>
    </div>
</div>
