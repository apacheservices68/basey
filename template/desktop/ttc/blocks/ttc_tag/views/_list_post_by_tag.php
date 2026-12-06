<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 11:22
 */

use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($lists)) : ?>
<?php foreach($lists as $item): ?>
    <article class="art-lastest">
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
                <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['id'])?>"><a data-comment="<?=$item['id']?>" href="<?= getLink($item['object_url']) ?>"
                       title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h3>
                <a class="cat" href="<?=$Term['slug']?>"><?=$Term['name']?></a>
                <p><?= minimizeSentence($item['object_excerpt'],100) ?></p>
            </div>
    </article>
<?php endforeach; ?>
<?php endif; ?>
