<?php use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use yii\helpers\Html;

if(!empty($child_object)) :
    foreach ($child_object as $key => $val) :
        $thumb= !empty($val['resources']['images'][0]['resource_url']) ? echoImageRatio($val['resources']['images'][0]['resource_url'], '1200') : getImgDefaultTtc();
        $thumb_lazy= !empty($val['resources']['images'][0]['resource_url']) ? echoImageRatio($val['resources']['images'][0]['resource_url'], '15') : getImgDefaultTtc();
        $char_url = !empty($val['character']) ?
            renderLink($val['character']['slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $val['character']['id']. '.html' : '';
        $count_like_char = !empty($val['character']) ?
            TtcHelpers::getCountLikeChars([$val['character']['id']], getenv('TTC_APP_ID')) : '';
        $likeOfchar = !empty($val['character']['id']) ? $count_like_char[$val['character']['id']] : 0;
        $avatar= !empty($val['character']) ? $val['character']['avatar'] : '';
        $avatar_path = preg_replace('/(https.*source\/)/m', '', $avatar);
        $ravatar = TtcHelpers::AvatarCdn($avatar_path,"60");
        $name = !empty($val['character']) ? $val['character']['name'] : '';
        $detail_id = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
        ?>
        <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>" data-index="<?=$key?>" data-target="#commentModal" data-toggle="modal">
            <img class="figer lazyload" src="<?= $thumb_lazy ?>"  data-original="<?=$thumb?>" alt="">
            <figcaption class="fig-author">
                <div class="author_1">
                    <a class="img-author" href="<?=$char_url?>"><img src="<?=$ravatar?>" alt="<?=$name?>"><strong><?=$name?></strong></a>
                    <a href="<?=$char_url?>"><?=$likeOfchar?> yêu thích</a>
                </div>
                <ul class="tool-bar tool-bar-border">
                    <li class="bar-comment"
                        data-linkgetcount="<?=getKeyCountCm($detail_id)?>">
                    </li>
                    <li><a title=""><i class="icon icon-comment"></i> Bình luận</a></li>
                </ul>
            </figcaption>
        </figure>
    <?php endforeach; ?>
    <?= $this->render('popup_comment',['data'=>$child_object]) ?>
<?php else: ?>
    <article id="content">
        <?=$content?>
    </article>
<?php endif; ?>