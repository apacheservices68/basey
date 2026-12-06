<?php use template\components\ttc\TtcHelpers;
if (!empty($data) && $data != '[]') :
    foreach ($data as $key => $re) :
        $thumb = !empty($re['object_thumbnail']) ? echoImageRatio($re['object_thumbnail'], '300', $re) : getImgDefaultTtc();
        $thumb_lazy = !empty($re['object_thumbnail']) ? echoImageRatio($re['object_thumbnail'], '15', $re) : getImgDefaultTtc();
        $detail_id = !empty($re['mapping_id']) ?  $re['mapping_id'] : $re['id'];
        $icon = TtcHelpers::checkIcon($re,'<i class="icon icon-video-d"></i>','<i class="icon icon-img-d"></i>');
        ?>
        <?php if($key <2) : ?>
        <article class="art-right">
            <a class="thumb" href="<?= getlink($re['object_url']) ?>"
               title="<?= $re['object_title'] ?>">
                <img class="lazyload img-115x115" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>" alt="<?= $re['object_title'] ?>">
                <?=$icon?>
            </a>
            <div class="des">
                <h4><a href="<?= getlink($re['object_url']) ?>"
                       title=""><?= $re['object_title'] ?></a></h4>
                <ul class="bar">
                    <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d"
                                                                 data-linkgetcount="<?= getKeyCountCm($detail_id) ?>"></i>
                        </a></li>
                </ul>
            </div>
        </article>
    <?php  endif; ?>
    <?php endforeach;  ?>
<?php else: ?>
    <?php if(!empty($tag_pos)) : ?>
        <?php foreach ($tag_pos as $key => $re) :
            $thumb = !empty($re['object_thumbnail']) ? echoImageRatio($re['object_thumbnail'], '300', $re) : getImgDefaultTtc();
            $thumb_lazy = !empty($re['object_thumbnail']) ? echoImageRatio($re['object_thumbnail'], '15', $re) : getImgDefaultTtc();
            $detail_id = !empty($re['mapping_id']) ?  $re['mapping_id'] : $re['id'];
            ?>
            <?php if($key <2) : ?>
            <article class="art-right">
                <a class="thumb" href="<?= getlink($re['object_url']) ?>"
                   title="<?= $re['object_title'] ?>"><img class="lazyload img-115x115"
                                                           src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>" alt=""></a>
                <div class="des">
                    <h4><a href="<?= getlink($re['object_url']) ?>"
                           title=""><?= $re['object_title'] ?></a></h4>
                    <ul class="bar">
                        <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d"
                                                                     data-linkgetcount="<?= getKeyCountCm($detail_id) ?>"></i>
                            </a></li>
                    </ul>
                </div>
            </article>
        <?php  endif; ?>
        <?php endforeach;  ?>
    <?php  endif; ?>
<?php  endif; ?>