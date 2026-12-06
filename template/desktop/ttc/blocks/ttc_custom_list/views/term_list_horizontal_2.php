<?php
/**
 * @author quocdaijr
 * @time 14:28, 15/03/2019
 * @package ${NAMESPACE}
 * @Block Biem hoa
 */

use template\desktop\ttc\blocks\ttc_custom_list\Constants;
use template\components\ttc\TtcHelpers;

?>
<!---------------------------BLock HOme Biem Hoa-------------------->
<?php if (!empty($list['data'])) : ?>
    <div class="list-news">
        <?php if (!empty($list['data'][Constants::LIST_PRIOR])) : ?>
            <?php
            $content = $list['data'][Constants::LIST_PRIOR][0]['object_content'];
            preg_match_all('@src="([^"]+)"@', $content, $match);
            $listImage = array_pop($match);
            ?>
            <article class="art-style">
                <div class="slick-thumb">
                    <?php if ($listImage) : ?>
                        <?php foreach ($listImage as $k => $src) : ?>
                            <?php
                            // replace src image from local assets to cdn assets
                            preg_match('/https?\:\/\/(?:[^\/?#]+)/', $src, $match);

                            $src = str_replace($match[0].'/ttc/r/', '', $src);
                            $src = !empty($src) ? echoImageRatio($src, '674', $list['data'][Constants::LIST_PRIOR]) : getImgDefaultTtc() ;
                            ?>
                            <div>
                                <a class="thumb"
                                   href="<?= getLink($list['data'][Constants::LIST_PRIOR][0]['object_url']) ?>"><img
                                            src="<?= $src ?>"
                                    alt='<?= $list['data'][Constants::LIST_PRIOR][0]['object_title'] ?>'
                                    ></a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="des">
                    <h3 class="hasComment" data-linkgetcount="<?=getKeyCountCm($list['data'][Constants::LIST_PRIOR][0]['id'])?>">
                        <a data-comment="<?= $list['data'][Constants::LIST_PRIOR][0]['id'] ?>"
                                              href="<?= getLink($list['data'][Constants::LIST_PRIOR][0]['object_url']) ?>"
                                              title="<?= $list['data'][Constants::LIST_PRIOR][0]['object_title'] ?>"><?= $list['data'][Constants::LIST_PRIOR][0]['object_title'] ?></a>
                    </h3>
                    <a class="btn-viewmore"
                       href="<?= getLink($list['data'][Constants::LIST_PRIOR][0]['object_url']) ?>" title="">Xem
                        thêm <i class="icon icon-viewmore"></i></a>
                </div>
            </article>
        <?php endif;?>
        <?php foreach ($list['data'][Constants::LIST_NEWEST] as $key => $item) : ?>
            <?php if ($key == 0) :?>
                <article class="art-lastest art-b" data-comment="<?=getKeyListCmSortLike($item['id'])?>">
                    <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><img
                                src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '270', $item) : getImgDefaultTtc() ?>"
                                style=""
                                alt='<?= $item['object_title'] ?>'
                        >
                        <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                    </a>
                    <div class="des">
                        <h3 class="hasComment">
                            <a  href="<?= getLink($item['object_url']) ?>"
                               title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                        </h3>
                       <span class="day" data-time="<?=$item['object_date']?>"></span>
                        <style>
                            .circle-holder {
                                width: 30px;
                                margin-top: 5px;
                                cursor: pointer;
                            }

                            .circle {
                                text-align: center;
                                line-height: 30px;
                                width: 30px;
                                border: 1px solid white;
                                background:#f8f9fa;
                                height: 30px;
                                border-radius: 50%;
                                float: left;
                                position: relative;
                                overflow: hidden;
                                margin-right: -30px;
                            }
                            .art2 {
                                top: -30px;
                            }
                            .char0 {
                                left: 0px;
                                color: #172b4d;
                            }
                            .char1 {
                                left: 25px;
                                color: #5e72e4;
                            }
                            .char2 {
                                left: 50px;
                                color: #11cdef;
                            }
                            .char3 {
                                left: 75px;
                                color: #2dce89;
                            }
                            .char4 {
                                left: 100px;
                                color: #f5365c;
                            }
                            .char5 {
                                left: 125px;
                                color: #fb6340;
                            }
                            .char6 {
                                left: 150px;
                                background: #f7e4e4;
                                color: black;
                                font-size: 10px;
                            }
                            .tst {
                                margin-top: -30px;
                                padding-left: 160px;
                            }

                        </style>
<!--                               ----------------------------- Author Biem hoa --------------->
                        <div class="author-layer-1">
                            <?php if (!empty($item['character_detail'])): ?>
                                <?php
                                $avatar1 = $item['character_detail']['character_banner_base_url'] . $item['character_detail']['character_avatar_path'];
                                $avatar2 = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $avatar1);
                                ?>
                                <a href="<?= $item['character_detail']['character_url'] ?>" title="<?= $item['character_detail']['character_name'] ?>">
                                    <img src="<?= !empty($avatar2) ? $avatar2 : getImgDefaultTtc() ?>" alt="">
                                    <span>
                                    <strong><?= $item['character_detail']['character_name'] ?></strong>
                                     <span> <?= $item['like_character'] ?> Yêu thích</span>
                                </span>
                                </a>
                            <?php endif; ?>
<!--                                    so nguoi binh luan -->
                            <div id="child0"  data-id="<?=$item['id']?>" class='circle-holder'>
                            </div>
                        </div>
                        <?php $related_object = !empty($item['related_objects'][0]) ? $item['related_objects'][0] : array() ?>
                        <?php if (!empty($related_object)) :
                            $link = TtcHelpers::getLinkObject($related_object);
                            ?>
                            <article class="art-s">
                                <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($related_object['id'])?>">
                                    <a data-comment="<?= $related_object['id'] ?>"
                                       href="<?= getLink($link) ?>"
                                       title="<?= $related_object['object_title'] ?>"><?= $related_object['object_title'] ?></a>
                                </h4>
                            </article>
                        <?php endif; ?>
                    </div>
                </article>
            <?php else: ?>
                <article class="art-lastest" data-comment="<?=getKeyListCmSortLike($item['id'])?>">
                    <a href="<?= getLink($item['object_url']) ?>" title=""><img
                                src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '205', $item) : getImgDefaultTtc() ?>"
                                style=""
                                alt='<?= $item['object_title'] ?>'
                        >
                        <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                    </a>
                    <div class="des">
                        <h3 class="hasComment"><a href="<?= getLink($item['object_url']) ?>"
                                                  title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                        </h3>
                        <span class="day" data-time="<?=$item['object_date']?>"></span>
                        <div id="author" class="author-layer-1">
                            <?php if (!empty($item['character_detail'])): ?>
                                <?php
                                $avatar3 = $item['character_detail']['character_banner_base_url'] . $item['character_detail']['character_avatar_path'];
                                $avatar4 = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $avatar3);
                                ?>
                                <a href="<?= $item['character_detail']['character_url'] ?>" title="<?= $item['character_detail']['character_name'] ?>">
                                    <img src="<?= !empty($avatar4) ? $avatar4 : getImgDefaultTtc() ?>" alt="">
                                    <span>
                                    <strong><?= $item['character_detail']['character_name'] ?></strong>
                                  <span> <?= $item['like_character'] ?> Yêu thích</span>
                                </span>
                                </a>
                            <?php endif; ?>
                            <div id="child<?=$key?>" data-id="<?= $item['id'] ?>" class='tst circle-holder'>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div class="list-news">
            <?php if (!empty($list['data'])): ?>
                <?php foreach ($list['data'] as $key => $item): ?>
                    <?php if ($key == 0): ?>
                        <article class="art-style">
                            <a class="thumb" href="<?= getLink($item['object_url']) ?>"><img
                                        src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '720', $item) : getImgDefaultTtc() ?>"
                                        alt='<?= $item['object_title'] ?>'
                                        >
                                        </a>
                            <div class="des">
                                <h3 class="hasComment"><a data-comment="<?= $item['id'] ?>"
                                                          href="<?= getLink($item['object_url']) ?>"
                                                          title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                                </h3>
                                <a class="btn-viewmore" href="<?= getLink($item['object_url']) ?>"
                                   title="<?= getLink($item['object_url']) ?>">Xem thêm <i
                                            class="icon icon-viewmore"></i></a>
                            </div>
                        </article>
                    <?php elseif ($key == 1): ?>
                        <article class="art-lastest art-b">
                            <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"><img
                                        src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '270', $item) : getImgDefaultTtc() ?>"
                                        style=""
                                        alt='<?= $item['object_title'] ?>'
                                >
                                <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                            </a>
                            <div class="des">
                                <h3 class="hasComment">
                                    <a data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                                       title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                                </h3>
                                <span class="day" data-time="<?=$item['object_date']?>"></span>
                                <?php $related_object = !empty($item['related_objects'][0]) ? $item['related_objects'][0] : array() ?>
                                <?php if (!empty($related_object)) :
                                    $link = TtcHelpers::getLinkObject($related_object);
                                    ?>
                                    <article class="art-s">
                                        <h4 class="hasComment" data-linkgetcount="<?=getKeyCountCm($related_object['id'])?>">
                                            <a data-comment="<?= $related_object['id'] ?>"
                                               href="<?= getLink($link) ?>"
                                               title="<?= $related_object['object_title'] ?>"><?= $related_object['object_title'] ?></a>
                                        </h4>
                                    </article>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php else: ?>
                        <article class="art-lastest">
                            <a href="<?= getLink($item['object_url']) ?>" title=""><img
                                        src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '205', $item) : getImgDefaultTtc() ?>"
                                        style=""
                                        alt='<?= $item['object_title'] ?>'
                                >
                                <?= isset($item['term_primary']) && $item['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video"></i>' : ''; ?>
                            </a>
                            <div class="des">
                                <h3 class="hasComment"><a data-comment="<?= $item['id'] ?>"
                                                          href="<?= getLink($item['object_url']) ?>"
                                                          title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a>
                                </h3>
                                <span class="day" data-time="<?=$item['object_date']?>"></span>

                            </div>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
<?php endif; ?>
<div class="modal fade" id="warningModal1" tabindex="-1" role="dialog">
    <input type="hidden" name="hidCCommentId"/>
    <input type="hidden" name="hidCObjectId"/>
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <div class="modal-body">
<!--                <h3 class="title-modal">Xem Trước Bình Luận</h3>-->
                <div id="show-cm" class="item-comment" >
                </div>

                <div class="container-fluid">
                    <div class="row centered">
                        <div class="col-sm-4 col-md-4">
                        </div>
                        <div class="col-sm-4 col-md-4">
                            <a href="javascript:;" class="viewmore">Xem chi tiết bình luận</a>
                        </div>
                        <div class="col-sm-4 col-md-4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
