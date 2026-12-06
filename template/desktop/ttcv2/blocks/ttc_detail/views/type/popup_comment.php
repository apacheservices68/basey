<?php
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use yii\helpers\Html;

?>
<!-- Modal comments -->
<div class="modal modal-comment commentModal" id="commentModal" data-id="detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="close close-modal" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="row">
                    <div class="col-lg-9">
                        <div class="fck">
                            <div class="modal-img">
                                <div class="slick-modal">
                                 <?php if(!empty($data)) :
                                    foreach($data as $key=>$val) :
                                        $thumb= !empty($val['resources']['images'][0]['resource_url']) ? echoImageRatio($val['resources']['images'][0]['resource_url'], '1200') : getImgDefaultTtc();
                                        $char_url = !empty($val['character']) ?
                                            renderLink($val['character']['slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $val['character']['id']. '.html' : '';
                                        $count_like_char = !empty($val['character']) ?
                                            TtcHelpers::getCountLikeChars([$val['character']['id']], getenv('TTC_APP_ID')) : '';
                                        $likeOfchar = !empty($val['character']['id']) ? $count_like_char[$val['character']['id']] : 0;
                                        $avatar= !empty($val['character']) ? $val['character']['avatar'] : '';
                                        $avatar_path = preg_replace('/(https.*source\/)/m', '', $avatar);
                                        $ravatar = TtcHelpers::AvatarCdn($avatar_path,"60");
                                        $name = !empty($val['character']) ? $val['character']['name'] : '';
                                        $detail_id = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'] ;
                                        $term_id =!empty($val['object_term']) ? $val['object_term'] : "" ;
                                        ?>
                                    <div data-childComment="<?=getKeyListCmNewest($detail_id) ?>"
                                         data-id="<?=$detail_id?>"
                                         data-title="<?=b6e($val['object_title']) ?>"
                                         data-termid="<?=$term_id ?>"
                                         data-ourl="<?=getlink($val['object_url'])?>">
                                        <figure>
                                            <div class="d-flex">
                                                <img src="<?=$thumb?>" alt="">
                                            </div>
                                            <figcaption class="fig-author">
                                                <div class="author_1">
                                                    <a class="img-author" href="<?=$char_url?>"><img src="<?=$ravatar?>" alt=""><strong>&nbsp;<?=$name?></strong></a>
                                                    <a href="#"><?=$likeOfchar?> yêu thích</a>
                                                </div>
<!--                                                <ul class="tool-bar tool-bar-border">-->
<!--                                                    <li><div class="fb-like" data-href="--><?//= getlink($val['object_url']) ?><!--" data-width="" data-width="" data-layout="button" data-action="like" data-size="small" data-show-faces="false" data-share="false"></div></li>-->
<!--                                                </ul>-->
                                            </figcaption>
                                        </figure>
                                    </div>
                                 <?php endforeach; endif;?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="title-under">
                            <span><i class="icon icon-comment-b"></i> Bình luận</span>
                        </div>
                        <div class="box-shadow">
                            <div class="detail-comment">
                                <div class="fliter-comment">
                                        <span>
                                            <select>
                                                <option>Mới nhất</option>
                                            </select>
                                        </span>
                                </div>
                                <ul class="wrapper-comment">
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
