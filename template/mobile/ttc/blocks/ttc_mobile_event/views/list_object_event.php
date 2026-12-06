<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 13/07/19
 * Time: 14:04
 */
use template\components\ttc\TtcHelpers;
if (!empty($lstObject)) : ?>
<!--    --><?//=isset($TagTracker)?$TagTracker:''?>
<style>
    .date-art {
        min-width: 115px;
        background: #f8f8f8;
        text-align: center;
        color: #333;
        font-weight: 400;
        font-size: 14px;
        display: flex;
    }
    .date-art strong {
        font-size: 16px;
        display: block;
        font-weight: 700;
    }
    .date-art span {
        margin: auto;
    }
    .des p {
        -webkit-box-orient: vertical;
        display: -webkit-box;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: normal;
        -webkit-line-clamp: 2;
    }
</style>
<div class="container">
    <ul class="list-news">
        <?php foreach ($lstObject as $key => $item) : ?>
            <?php
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $weekday =date('l',(int)$item['object_date']);
            $weekday = strtolower($weekday);
            switch($weekday) {
                case 'monday':
                    $weekday = 'Thứ hai';
                    break;
                case 'tuesday':
                    $weekday = 'Thứ ba';
                    break;
                case 'wednesday':
                    $weekday = 'Thứ tư';
                    break;
                case 'thursday':
                    $weekday = 'Thứ năm';
                    break;
                case 'friday':
                    $weekday = 'Thứ sáu';
                    break;
                case 'saturday':
                    $weekday = 'Thứ bảy';
                    break;
                default:
                    $weekday = 'Chủ nhật';
                    break;
            }
            ?>
        <li>
            <article class="art art-new">
                <div class="date-art">
                            <span> <strong><?php echo $weekday; ?></strong>
                                <?php echo date('d/m', (int)$item['object_date']); ?></span>
                </div>
                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>">
                    <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'],
                        '226', $item) : getImgDefaultTtc() ?>" style=""
                         alt='<?= $item['object_title'] ?>'
                    >
                    <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : '';?>
                </a>
                <div class="des">
                    <?php
                    $Term = TtcHelpers::printTermObj($item['term_primary']);
                    ?>
                    <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>">
                        <a href="<?= getLink($item['object_url']) ?>"
                           title="<?= $item['object_title'] ?>"
                            data-comment="<?=$item['id']?>">
                            <?= $item['object_title'] ?>
                        </a>
                    </h3>
                    <a class="link-cat" href="<?=$Term['slug']?>"><?=$Term['name']?></a>
                    <p><?= minimizeSentence($item['object_excerpt'],100) ?></p>
                </div>
            </article>
        </li>
        <?php endforeach;?>
    </ul>
    <?php if($hasNextPage === true): ?>
        <?php
        $slug = $this->context->page['slug'];
        $id = (int)q()->get('id');
        $blockId = $this->context->block['block_id'];
        $blockName = $this->context->id;
        $token = Yii::$app->request->getCsrfToken();
        $tagAppend ='.list-news';
        ?>
        <div class="tool-bar">
            <button type="button" class="btn-readmore-1" onclick="loadTagAjax(
                    '<?=$slug?>','<?=$id?>', '<?=$blockId?>', '<?=$blockName?>', '<?=$token?>'
                    ,'<?= $tagAppend?>')" style="width: 100%">Xem thêm
                <i aria-hidden="true" class="fa fa-angle-down"></i>
            </button>
            <span id="loading" style="display: none;">Loading ...</span>
            <input type="hidden" id="page_number" value="1">
        </div>
    <?php endif;?>
</div>
<?php endif; ?>
