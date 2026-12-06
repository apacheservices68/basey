<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 11:22
 */

use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($list)) : ?>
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
                <?php if ($item['object_comment_count'] > 0) : ?>
                    <span class="outer-icon">
                            <span class="number"><?= $item['object_comment_count'] ?></span>
                           <i class="icon icon-comment"></i>
                       </span>
                <?php endif ?>
                <h3><a href="<?= getLink($item['object_url']); ?>"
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
            <a href="<?= getLink($item['object_url']); ?>" title="" class="thumbs">
                <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '475') : getImgDefaultTtc() ?>"
                     class="lazy" style=""
                    alt='<?= $item['object_title'] ?>'
                >
                <?= isset($item['icon'][0]) && $item['icon'][0] == \common\components\constants\object\Constant::OBJECT_ICON_VIDEO ? '<i class="icon icon-video"></i>' : null; ?>
            </a>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
