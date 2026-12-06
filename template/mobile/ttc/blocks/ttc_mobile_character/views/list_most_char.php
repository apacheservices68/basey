<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 28/03/2019
 * Time: 10:31
 */
?>
<style>
    .link-1 {
        position: absolute;
        left: 0;
        bottom: 0;
        color: #aaa;
        margin-bottom: 0px;
        font-size: 13px;
    }
    #btn-recm-1 {
        text-align: center;
    }
</style>
<?php if (!empty($data['list'])):?>
<div class="container">
    <div class="block-other">
        <ul class="list-news">
            <?php foreach ($data['list'] as $key => $item): ?>
                <?php if (!empty($item['object_character'][0])): ?>
                    <li>
                        <article class="art art-video-new no-border" data-comment="<?=getKeyListCmSortLike($item['object_character'][0]['id'])?>">
                            <a href="<?= getLink($item['object_character'][0]['object_url']) ?>" title="<?= $item['object_character'][0]['object_title']?>" class="thumbs">
                                <img src="<?= !empty($item['object_character'][0]['object_thumbnail']) ? echoImageRatio($item['object_character'][0]['object_thumbnail'], '226') : getImgDefaultTtc()?>" class="lazy" style=""></a>
                            <div class="des">
                                <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($item['object_character'][0]['id'])?>">
                                    <a href="<?= getLink($item['object_character'][0]['object_url']) ?>"
                                       title="<?= $item['object_character'][0]['object_title']?>">
                                        ​<?= $item['object_character'][0]['object_title']?>
                                    </a>
                                </h3>
                                <div class="author-layer-1">
                                    <a href="<?= $item['character_url']?>" title="<?= $item['character_name']?>">
                                        <span><strong><?= $item['character_name']?></strong>
                                         Yêu thích <?=$item['like_character']?>
                                        </span>
                                    </a>
                            </div>
                                <ul id="child<?=$key?>"  data-id="<?=$item['object_character'][0]['id']?>" class='circle-holder'>
                                </ul>
                        </article>
                    </li>
                <?php endif;?>
            <?php endforeach;?>
        </ul>
    </div>
    <div class="modal top fade" id="warningModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <br>
                <div class="wrapper-comment" >
                    <div id="show-cm" class="item-comment" >
                    </div>
                    <div class="container-fluid" id="btn-recm-1">
                        <a href="javascript:;" class="viewmore-12">Xem thêm</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif;?>
</div>
