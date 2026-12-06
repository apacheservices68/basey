<?php use template\components\ttc\TtcHelpers;
use template\desktop\ttcv2\blocks\ttc_detail\Constants;
?>
<div class="title-style-1">
    Tin Mới khác
</div>
<?php if(!empty($data)) : ?>
<div class="row row-style">
    <?php foreach ($data as $key => $val) :
        if($key<5) :
            $url = !empty($val['object_url']) ?  getlink($val['object_url']) : '';
            $title = !empty($val['object_title']) ? $val['object_title'] : '';
            $id = !empty($val['id']) ? $val['id'] : '';
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '1852',$val) : getImgDefaultTtc();
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $id;
            $primaryTerm = !empty($val['term_primary']) ? $val['term_primary'] : '';
            $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video-d"></i>','<i class="icon icon-img-d"></i>');
            ?>
            <div class="col-lg-5-2">
                <article class="art-1">
                    <div class="box-shadow">
                        <a class="thumb thumb-200x300" href="<?=$url?>" title="<?=$title?>">
                            <img class="lazyload img-200x300" src="<?=$thumb?>" data-original="<?=$thumb?>" alt="<?= $title ?>">
                        </a>
                        <div class="des">
                            <h3><a href="<?=$url?>" title="<?=$val['object_title']?>"><?=$icon?><?=$title?></a></h3>
                            <ul class="bar">
                                <li><a href="javascript:void(0)" title=""><i class="icon icon-binhluan-d" data-linkgetcount="<?=getKeyCountCm($detail_id)?>"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </article>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<?php endif; ?>
