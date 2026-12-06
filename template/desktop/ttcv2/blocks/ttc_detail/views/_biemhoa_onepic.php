<?php
?>
<?php use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;
use template\desktop\ttcv2\blocks\ttc_detail\Constants;
use yii\helpers\Html;
if (!empty($data)) : ?>
    <section class="content">
        <section class="section">
            <div class="fck">
                <p><strong><?= $data['object_excerpt'] ?></strong></p>
                <?=isset($imgTracker) ? $imgTracker : ''?>
                <?php if (!empty($data['child_objects'])) :
                    foreach ($data['child_objects'] as $key => $val) :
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
                        $detail_id = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
                        ?>
                        <input type="hidden" name="hidObjectId" value="<?= $detail_id ?>">
                        <input type="hidden" name="hidKeyListCmNewest" value="<?= getKeyListCmNewest($detail_id) ?>">
                        <input type="hidden" name="hidKeyListCmSortLike" value="<?= getKeyListCmSortLike($detail_id) ?>">
                        <input type="hidden" name="hidObjectTitle" value="<?= b6e($val['object_title']) ?>">
                        <input type="hidden" name="hidTermId" value="<?= $val['object_term'] ?>">
                        <figure data-childComment="<?= getKeyListCmNewest($detail_id) ?>" data-index="<?=$key?>">
                            <img class="figer" src="<?=$thumb?>">
                            <figcaption class="fig-author">
                                <div class="author_1">
                                    <a class="img-author" href="<?=$char_url?>"><img src="<?=$ravatar?>" alt="<?=$name?>"><strong><?=$name?></strong></a>
                                    <a href="<?=$char_url?>"><?=$likeOfchar?> yêu thích</a>
                                </div>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php  $check_comic= false;
            if(!empty($data['object_terms'])) {
                foreach ($data['object_terms'] as $term) {
                    if (!empty($term['id']) && $term['id'] == getenv('TTC_TERM_TRUYEN_TRANH')) {
                        $check_comic = true;
                        break;
                    }
                }
            }
            if ($check_comic==true) : ?>
                <div class="fig-author">
                    <?php
                    $character = z()->dbHelper->getCharacterById($data['character_id']);
                    if (!empty($character)) : ?>
                        <?php
                        $char_url = renderLink($character['character_slug'], PageConstant::PAGE_PREFIX_CHARACTER) . '-' . $character['id'] . '.html';
                        $char_name = $character['character_name'];
                        $avatar = TtcHelpers::AvatarCdn($character['character_avatar_path'],"40");
                        $count_like_char = TtcHelpers::getCountLikeChars([$character['id']], getenv('TTC_APP_ID'));
                        $likeOfchar = !empty($count_like_char[$character['id']]) ? $count_like_char[$character['id']] : 0;
                        ?>
                        <div class="author_1">
                            <a class="img-author" href="<?=$char_url?>"><img src="<?= $avatar ?>" alt=""><strong><?= $char_name ?></strong></a>
                            <a href="javascript:void(0)"><?=$likeOfchar?> yêu thích</a>
                        </div>
                    <?php endif; ?>
                    <ul class="tool-bar tool-bar-slide">
                        <!--                        <li><a href="#" title="">Xem Thêm</a></li>-->
                        <?php if(!empty($data['topic'])) :  ?>
                            <li class="date"><a class="category" href="<?=TtcHelpers::printTagLink($data['topic']['tag_slug'],$data['topic']['id'])?>" tabindex="0"><?=$data['topic']['tag_name']?></a></li>
                        <?php endif; ?>
                        <?php if(!empty($chapter)) : ?>
                            <li class="slide-chapter">
                                <?php if (!empty($chapter['left'][0]['object_url'])) : ?>
                                    <a class="btn-prev-chapter" href="<?= getLink($chapter['left'][0]['object_url']) ?>"
                                       title=""></a>
                                <?php else : ?>
                                    <a class="btn-prev-chapter disable" href="javascript:void(0)" title=""></a>
                                <?php endif; ?>
                                <span><?= !empty($chapter['order']) ? $chapter['order'] : 0; ?></span>
                                <?php if (!empty($chapter['right'][0]['object_url'])) : ?>
                                    <a class="btn-next-chapter" href="<?= getLink($chapter['right'][0]['object_url']) ?>"
                                       title=""></a>
                                <?php else : ?>
                                    <a class="btn-next-chapter disable" href="javascript:void(0)" title=""></a>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <strong>
                <?php if (!empty($data['tags'])): ?>
                    <ul class="slide-tags" style="margin: 11px 0">
                        <?php foreach ($data['tags'] as $value) :
                            $list = z()->dbHelper->getListByTag($value['id'], 5, 1, array(-1, time()), []);
                            if (!empty($list) && is_array($list)) :
                                $rand = array_rand($list);
                                $thumb = !empty($list[$rand]['object_thumbnail']) ? echoImageRatio($list[$rand]['object_thumbnail'], '60', $list[$rand]) : getImgDefaultTtc();
                                $tag_slug = TtcHelpers::printTagLink($value['tag_slug'], $value['id']);
                                $tag_name = TtcHelpers::printTagName($value['tag_name']);
                                ?>
                                <li class="slide-tags-item">
                                    <img src="<?= $thumb ?>" alt="">
                                    <a href="<?= !empty($tag_slug) ? $tag_slug : '' ?>"><?= !empty($tag_name) ? $tag_name : '' ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <div class="outer-bar outer-bar-fck" style="margin-top: 0">
                    <ul class="bar d-flex">
                        <iframe src="https://www.facebook.com/plugins/like.php?href=<?=$val['object_url']?>&width=174&layout=button_count&action=like&size=large&share=true&height=21&appId=567119830804487" width="180" height="28" style="border: none; visibility: visible; width: 180px; height: 28px;" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
                    </ul>
                </div>
            </strong>
        </section>
        <div class="title-under">
            <span>Tin liên quan</span>
        </div>
        <section class="section">
            <div class="d-flex">
                <div class="box-left-style">
                    <?= $this->render('top_related', ['data' => $data['top_related_objects'],'tag_pos'=>!empty($tag_pos) ? $tag_pos : []]) ?>
                </div>
                <div class="box-right-style box-300">
                    <div id="ad300x250Article1" class="block-bar block-qc">
                    </div>
                </div>
            </div>
        </section>
        <div class="title-under">
            <span><i class="icon icon-comment-b"></i> Bình luận</span>
        </div>
        <section class="comment-container section section-comment">
            <div id="write-comment"></div>
            <div class="detail-comment">
            </div>
        </section>
        <div id="ad640x320Article2" class="banner-middle">
        </div>
    </section>
<?php endif; ?>
