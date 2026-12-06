<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

if (!empty($list)) : ?>
    <?php foreach ($list as $key => $val) :
        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15',$val) : getImgDefaultTtc();
        $character = z()->dbHelper->getCharacterById($val['character_id']);
        $timeAgo = date('d/m/Y H:i', $val['object_date']);
        $title = TtcHelpers::limit($val['object_title'], 47, '...');
        $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
        $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
        ?>
        <div class="col-lg-4">
            <article class="art-1 art-comic-list">
                <div class="box-shadow">
                    <a class="thumb thumb-253x380" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                        <img class="lazyload img-253x380" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>" style="" alt="<?= $val['object_title'] ?>">
                        <?=$icon?>
                    </a>
                    <div class="des">
                        <?php if (!empty($character)) : ?>
                            <?php
                            $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                            $char_name = $character['character_name'];
                            $avatar = TtcHelpers::AvatarCdn($character['character_avatar_path'],"60");
                            ?>
                            <a class="icon-author" href="<?= $char_url ?>" tabindex="0"><img src="<?= $avatar ?>"
                                                                                             alt="<?= $char_name ?>"></a>
                        <?php endif; ?>
                        <span class="date"><?= $timeAgo ?></span>
                        <h3><a href="<?= getlink($val['object_url']) ?>"
                               title="<?= $val['object_title'] ?>"><?= $title ?></a></h3>
                        <ul class="bar">
                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                        </ul>
                    </div>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
