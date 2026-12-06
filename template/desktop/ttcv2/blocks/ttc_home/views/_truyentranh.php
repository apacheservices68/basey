<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

$icon = TtcHelpers::getIconbyTermid(getenv('TTC_TERM_TRUYEN_TRANH'),'img');
$term = TtcHelpers::printTermObj(getenv('TTC_TERM_TRUYEN_TRANH'));
?>
<?php if(!empty($data)) : ?>
<section class="section">
    <div class="title title-icon">
        <div>
            <h3><a href="<?=$term['slug']?>"><img src="<?=$icon?>" alt=""><span><?=$term['name']?></span></a></h3>
        </div>
    </div>
    <div class="outer-comic">
        <div class="slider-comic">
            <?php foreach ($data as $key => $val) : ?>
                <?php
                $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
                $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                $character = z()->dbHelper->getCharacterById($val['character_id']);
                $term = TtcHelpers::printTermObj($val['term_primary']);
                $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
                $icon = TtcHelpers::checkIcon($val,'','<i class="icon icon-img-d"></i>');
                ?>
            <div>
                <article class="art-comic">
                    <a class="thumb thumb-300x440" href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>">
                        <img class="lazyload img-300x440" src="<?=$thumb_lazy?>" data-original="<?=$thumb?>" alt="<?= $val['object_title'] ?>">
                        <?php if(!empty($character)) : ?>
                            <?php
                            $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                            $avatar = TtcHelpers::AvatarCdn( $character['character_avatar_path'],"40");
                            ?>
                            <a class="icon-author" href="<?= getlink($val['object_url']) ?>"><img src="<?=$avatar?>" alt=""></a>
                        <?php endif; ?>
                    </a>
                    <div class="des">
                        <?php if(!empty($val['topic_id'])) : ?>
                            <a class="category" href="<?=TtcHelpers::printTagLink($val['topic']['tag_slug'],$val['topic']['id'])?>"><?=$val['topic']['tag_name']?></a>
                        <?php endif; ?>
                        <h4><a href="<?= getlink($val['object_url']) ?>" title="<?= $val['object_title'] ?>"><?=$icon?> <?= $val['object_title'] ?></a></h4>
                        <ul class="bar">
                            <li><?= TtcHelpers::renderLinkIframe($val['id'],$val['term_primary'])?></li>
                            <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                        </ul>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
