<?php use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$pslug = !empty(q()->get('pslug')) ? q()->get('pslug') : '';
$character = !empty($data['character']) ? $data['character'] : '';
if(!empty($data)) : ?>
<section class="page-section">
    <div class="container">
        <?php foreach ($data as $key=>$val) :
            $timeAgo =  date('d/m/Y', $val['object_date']);
            $detail_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            $thumb= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '605') : getImgDefaultTtc();
            $thumb_lazy= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
            $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
            ?>
        <article class="art-4 mb-4 mt-4">
            <?php if(!empty($val['object_character'])) : ?>
                <?php
                $char_url = renderLink($val['object_character']['slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $val['object_character']['id'] . '.html';
                $char_name =  !empty($val['object_character']['name']) ? $val['object_character']['name'] : '';
                $avatar_path = preg_replace('/(https.*source\/)/m', '', !empty($val['object_character']['avatar']) ? $val['object_character']['avatar'] : '');
                $avatar = TtcHelpers::AvatarCdn($avatar_path,"60");
                /*-------------count like----------*/
                $count_like_char = TtcHelpers::getCountLikeChars([$val['object_character']['id'] ], getenv('TTC_APP_ID'));
                $likeOfchar = !empty($count_like_char[$val['object_character']['id'] ]) ? $count_like_char[$val['object_character']['id'] ] : 0;
                ?>
                <div class="author_1">
                    <a class="img-author" href="<?=$char_url?>"><img src="<?=$avatar?>" alt=""><strong><?=$char_name?></strong></a>
                    <a href="<?=$char_url?>"><?=$likeOfchar?> yêu thích</a>
                </div>
            <?php endif; ?>
            <h3><a href="<?= getlink($val['object_url']) ?>" title="<?=$val['object_title']?>"><?=$val['object_title']?></a></h3>
<!--            <span class="time"><i class="icon icon-clock"></i> --><?//=$timeAgo?><!--</span>-->
            <div class="outer-thumb">
                <a class="thumbs" href="<?= getlink($val['object_url']) ?>">
                    <img class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="<?=$val['object_title']?>">
                </a>
            </div>
            <?php if (!empty($val['tags'])): ?>
                <ul class="slide-tags">
                    <?php foreach ($val['tags'] as $v) :
                        $list = z()->dbHelper->getListByTag($v['id'], 5,1, array(-1, time()), []);
                        if(!empty($list) && is_array($list)) :
                            $rand = array_rand($list);
                            $thumb = !empty($list[$rand]['object_thumbnail']) ? echoImageRatio($list[$rand]['object_thumbnail'], '60', $list[$rand]) : getImgDefaultTtc();
                            $tag_slug = TtcHelpers::printTagLink($v['tag_slug'], $v['id']);
                            $tag_name = TtcHelpers::printTagName($v['tag_name']);
                            ?>
                            <li class="slide-tags-item">
                                <img src="<?=$thumb?>>" alt="">
                                <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"> <?= !empty($tag_name) ? $tag_name : '' ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <div class="detail-comment mt-3">
                <ul class="wrapper-comment cm-wrap" data-cm="<?=getKeyListCmNewest($cm_id)?>">
                </ul>
                <div class="comment-write comment-write-1">
                    <div class="txtarea-comment">
                        <span style="color: #00000070;">Viết bình luận</span>
                        <span class="btn-sticker"></span>
                    </div>
                    <span class="border-radius"></span>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
        <input type="hidden" class="add_html" value="">
        <?php if ($hasNextPage === true) : ?>
            <div class="loadmore-category" id="tool">
                <article style="display:none;" class="art-holder art-4 mb-4 mt-4">
                    <div class="author_1">
                        <a class="img-author" href="#">
                            <img src="" size="" alt="">
                            <strong></strong>
                        </a>
                        <span></span>
                    </div>
                    <h3></h3>
                    <h3></h3>
                    <span class="time"></span>
                    <div class="outer-thumb">
                    </div>
                    <ul class="bar d-flex">
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                    <ul class="tool-bar tool-bar-border">
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                </article>
                <!--default page when page load success is one-->
                <input type="hidden" id="page_number" value="1">
            </div>
            <button class="btn-more-down" style="display: none; background-size: 55px;"></button>
        <?php endif; ?>
    </div>
</section>
<?php endif;?>
<?php
$js = <<<JS
CallAJaxLoadmoreCharacter = (page_number, div_append,loading,slug, blockid, blockname, pslug, id = '',time,btn,type) => {
    let o = parseInt($(page_number).val()) + 1;
    let u = AppConfig.idDomain + "/page?slug=" + slug + "&ajax=" + blockid + "---" + blockname + "&pslug=" + pslug + "&id=" + id;
    let data = {page_number: o};
    $.ajax({
        type: "GET",
        url: u,
        data: data,
        beforeSend: function (e) {
            $(loading).fadeIn("slow");
        },
        success: function (e) {
            setTimeout(function () {
             $(div_append).before(e.data);
                $(page_number).val(e.page_number);
                if (e.data) {
                    new CountComment();
                }
            }, time);
        },
        error: function (e) {
            console.log(e);
            $(loading).fadeOut("slow");
        }
    }).done(function (e) {
        $(loading).fadeOut("slow");
        if(e.hasNextPage===false || e.data==""){
            $(btn).hide();
        }
    });
}
    $('.btn-more-down').click(()=>{
       CallAJaxLoadmoreCharacter('#page_number','.add_html','.tool','$slug','$blockId','$blockName','$pslug','',50,'.btn-more-down')
    })
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>

