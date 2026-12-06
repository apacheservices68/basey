<?php
use template\components\ttc\TtcHelpers;
$slug = $this->context->page['slug'];
$blockId = $this->context->block['block_id'];
$blockName = $this->context->id;
$token = Yii::$app->request->getCsrfToken();
$tslug = !empty(q()->get('tslug')) ? q()->get('tslug') : '';
$hasNextPage = isset($hasNextPage) ? $hasNextPage : true;
$id = q()->get('id', 0);
?>
    <header>
        <div class="container">
            <?php
            if(!empty($tag)) :
                $tag_option = !empty($tag['tag_option']) ? $tag['tag_option'] : 0;
                if($tag_option==1) : ?>
                 <div class="topic">
                    <h2 class="topic-title">Theo từ khóa</h2>
                    <a href="/"><i class="icon icon-home"></i></a>
                </div>
                <div class="slide-tags">
                     <div class="slide-tags-item"><a href="<?=TtcHelpers::printTagLink($tag['tag_slug'],$tag['id'])?>"><?=$tag['tag_name']?></a></div>
                </div>
                <?php else : ?>
                 <div class="topic">
                    <h2 class="topic-title"> Chủ Đề </h2>
                    <a href="/"><i class="icon icon-home"></i></a>
                </div>
                <h1 class="topic-keyword"><a href="<?=TtcHelpers::printTagLink($tag['tag_slug'],$tag['id'])?>"><?=$tag['tag_name']?></a></h1>
                <?php endif;
            endif;?>
        </div>
    </header>
    <span class="border-1"></span>
    <!--  Section hashtag-->
    <section class="page-section mt-4">
        <?php if(!empty($data)) :
           foreach ($data as $key=>$val) :
               $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475') : getImgDefaultTtc();
               $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
               $TimAgo= date('d/m/Y', $val['object_date']);
               $term= TtcHelpers::printTermObj($val['term_primary']);
               $src = getenv('VCC_ASSET_CDN') . '/' . getenv('RESOURCE_ALIAS') . '/sources/mimg/transparent.png';
               $listChild = !empty($val['child_objects']) ? $val['child_objects'] : [];
               $cm_id = !empty($val['mapping_id']) ?  $val['mapping_id'] : $val['id'];
               $icon = TtcHelpers::checkIcon($val,'<i class="icon icon-video"></i>','<i class="icon icon-img" style="top: -123px;"></i>');
           ?>
            <article class="art-3 mb-4">
                <h3><a href="<?=getlink($val['object_url'])?>" title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h3>
                <div class="outer-time">
                    <a class="category" href="<?=$term['slug']?>"><?=$term['name']?></a>
                    <span class="time"><i class="icon icon-clock"></i><?=$TimAgo?></span>
                </div>
                <div class="outer-thumb">
                    <a class="thumbs" href="<?=getlink($val['object_url'])?>">
                         <?= $icon?>
                      <img  class="lazyload" src="<?=$thumb_lazy?>"  data-original="<?= $thumb ?>" alt="">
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
            <?php if ($hasNextPage === true) : ?>
                <div class="loadmore-category" id="tool" style="display: none">
                    <article class="art-holder art-4 mb-4 mt-4">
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
                <button class="btn-readMore" style="display: none">Xem thêm</button>
            <?php endif; ?>
        <?php endif; ?>
    </section>

<?php
$js = <<<JS
$('.header').remove();
$('.tool-top').remove();
$('.sidebar').remove();
$('.list-logo').remove();
function  loadTagAjax(slug,id,blockId,blockName, token)
{
    var o = parseInt($("#page_number").val()) + 1;
    var u = AppConfig.idDomain + "/page?slug="+slug+"&id="+id+"&ajax="+blockId+"---"+blockName;
    $.ajax({
        type: "GET",
        url: u,
        data: {
            page_number: o,
        },
        beforeSend: function () {
            $("#tool").show();
        },
        success: function (e) {
            $('#tool').before(e.data);
            $('#page_number').val(e.page_number);
             new CommentAllpage();
            $(".modal-content .slide-tags,.slide-tags").not('.slick-initialized').slick({
                variableWidth: true,
                slidesToScroll: 3
            })
             $(".lazyload").lazyload({
                            threshold: 200,
                        });
           if(e.hasNextPage == false){
               $(window).unbind('scroll',scrollHandle);
           }
        },
        error: function (e) {
            console.log(e);
        }
    }).done(function (e) {
          $("#tool").hide();
    });
}
    $(window).scroll(scrollHandle);
    function scrollHandle() {
        if($(window).scrollTop() === $(document).height() - $(window).height()) {
            setTimeout(function () {
                loadTagAjax('$slug','$id', '$blockId', '$blockName', '$token');
            }, 1000);
          
        }
    }
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>