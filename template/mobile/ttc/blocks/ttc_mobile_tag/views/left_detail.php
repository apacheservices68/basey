<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 11:22
 */

use template\components\ttc\TtcHelpers;

$ran_img = rand(0, count($list) - 1);
?>
<?php if (!empty($list)) : ?>
    <?= isset($TagTracker) ? $TagTracker : '' ?>
    <style>
        .list-news {
            margin-left: -10px;
        }

        .cate-link {
            font-weight: 500;
            color: #9b9b9b;
        }
    </style>
    <!--    <article class="art-main"><a href="#" title="" class="thumbs"><img src="--><? //= !empty($list[$ran_img]['object_thumbnail']) ? echoImageApi($list[$ran_img]['object_thumbnail'], 's475') : getImgDefaultTtc()?><!--" class="lazy" style=""></a>-->
    <!--    </article>-->
    <div class="container">
        <div class="title-border">
            <h2><?= !empty($tag_name['tag_name']) ? $tag_name['tag_name'] : q()->get('pslug') ?></h2>
        </div>
        <ul class="list-news">
            <li>
                <?php foreach ($list as $key => $item) : ?>
                    <?php
                    date_default_timezone_set('Asia/Ho_Chi_Minh');
                    $weekday = date('l', (int)$item['object_date']);
                    $weekday = strtolower($weekday);
                    switch ($weekday) {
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
                    <article class="art art-new">
                        <div class="des">
                            <h3><a href="<?= getLink($item['object_url']) ?>"
                                   title="<?= $item['object_title'] ?>">​<?= $item['object_title'] ?></a></h3>
                            <strong><?php echo $weekday; ?></strong>
                            <?php echo date('d/m', (int)$item['object_date']); ?>
                            <br>
                            <?php
                            $Term = TtcHelpers::printTermObj($item['term_primary']);
                            ?>
                            <a href="<?= $Term['slug'] ?>" title="<?= $Term['name'] ?>" class="cate-link">
                                <?= $Term['name'] ?>
                            </a>
                        </div>
                        <a href="<?= getLink($item['object_url']) ?>" title="" class="thumbs">
                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '475') : getImgDefaultTtc() ?>"
                                 class="lazy" style=""
                                 alt='<?= $item['object_title'] ?>'
                            >
                            <?= isset($item['icon'][0]) && $item['icon'][0] == \common\components\constants\object\Constant::OBJECT_ICON_VIDEO ? '<i class="icon icon-video"></i>' : null; ?>
                        </a>

                    </article>
                <?php endforeach; ?>
            </li>
        </ul>
    </div>
    <?php if ($hasNextPage === true): ?>
        <?php
        $slug = $this->context->page['slug'];
//        $id = (int)q()->get('id');
        $id = !empty($tag_name['tag_slug']) ? $tag_name['tag_slug'] : q()->get('pslug', '');
        $blockId = $this->context->block['block_id'];
        $blockName = $this->context->id;
        $token = Yii::$app->request->getCsrfToken();
        ?>
        <div class="tool-bar">
            <button type="button" class="btn-readmore-1" style="width: 100%;" onclick="loadTagAjax(
                    '<?= $slug ?>','<?= $id ?>', '<?= $blockId ?>', '<?= $blockName ?>', '<?= $token ?>'
                    )">Xem thêm <i aria-hidden="true" class="fa fa-angle-down"></i></button>
            <span id="loading" style="display: none;">Loading ...</span>
            <input type="hidden" id="page_number" value="<?= $this->context->page_number ?>">
        </div>
    <?php endif; ?>
<?php endif; ?>
