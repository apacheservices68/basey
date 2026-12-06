<?php use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

$title = TtcHelpers::getIconsTermid(getenv('TTC_TERM_BIEM_HOA'), 'img');
?>
<section class="section">
    <div class="title title-icon">
        <h2 class="orange"><?= $title ?></h2>
        <?php
        if (!empty($list_char)) : ?>
            <ul class="list-author">
                <?php foreach ($list_char as $k => $value) : if ($k < 6) :
                    $char_url = renderLink($value['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $value['id'] . '.html';
                    $char_name = $value['character_name'];
                    $avatar_lazy = TtcHelpers::AvatarCdn($value['character_avatar_path'], "15");
                    $avatar = TtcHelpers::AvatarCdn($value['character_avatar_path'], "60");
                    ?>
                    <li>
                        <a href="<?= $char_url ?>" title="<?= $char_name ?>">
                            <img class="lazyload" src="<?= $avatar_lazy ?>" data-original="<?= $avatar ?>"
                                 alt="<?= $char_name ?>">
                        </a>
                    </li>
                <?php endif;endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php if (!empty($data[0])) :
        $url = getlink($data[0]['object_url']);
        $thumb = !empty($data[0]['object_thumbnail']) ? echoImageRatio($data[0]['object_thumbnail'], '720', $data[0]) : getImgDefaultTtc();
        $thumb_lazy = !empty($data[0]['object_thumbnail']) ? echoImageRatio($data[0]['object_thumbnail'], '15') : getImgDefaultTtc();
        $mapid = !empty($data[0]['mapping_id']) ? $data[0]['mapping_id'] : $data[0]['id'];
        ?>
        <article class="art-new-bh">
            <a class="thumb" href="<?= $url ?>" title="<?= $data[0]['object_title'] ?>">
                <img class="lazyload img-4x3" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                     alt="<?= $data[0]['object_title'] ?>">
            </a>
            <div class="des">
                <ul class="bar">
                    <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                </ul>
                <h3><a href="<?= $url ?>" title="<?= $data[0]['object_title'] ?>"><?= $data[0]['object_title'] ?></a>
                </h3>
                <p><?= $data[0]['object_excerpt'] ?></p>
                <ul class="list-s">
                    <?php foreach ($data as $key => $val) :
                        $url = getlink($val['object_url']);
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '720', $val) : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $mapid = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
                        if ($key > 3) :
                            ?>
                            <li>
                                <article class="art-new-small">
                                    <a class="thumb" href="<?= $url ?>" title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-1x1" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h5><a href="<?= $url ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h5>
                                    </div>
                                </article>
                            </li>
                        <?php endif; endforeach; ?>
                </ul>
            </div>
        </article>
    <?php endif; ?>
    <span class="border-1"></span>
    <div class="row">
        <?php foreach ($data as $key => $val) :
            $url = getlink($val['object_url']);
            $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '720', $val) : getImgDefaultTtc();
            $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $mapid = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
            if ($key != 0 && $key < 4) :
                ?>
                <div class="col-lg-4">
                    <article class="art-4">
                        <a class="thumb" href="<?= $url ?>" title="<?= $val['object_title'] ?>">
                            <img class="lazyload img-4x3" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                                 alt="<?= $val['object_title'] ?>">
                        </a>
                        <div class="des">
                            <ul class="bar">
                                <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                            data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                            </ul>
                            <h4><a href="<?= $url ?>"
                                   title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a>
                            </h4>
                        </div>
                    </article>
                </div>
            <?php endif; endforeach; ?>
    </div>
</section>