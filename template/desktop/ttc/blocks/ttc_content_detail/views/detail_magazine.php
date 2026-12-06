<?php
/**
 * Created by PhpStorm.
 * User: loinguyen
 * Date: 14/03/19
 * Time: 14:02
 */
use common\components\constants\pageblock\PageConstant;
use template\components\ttc\TtcHelpers;

?>
<?=isset($imgTracker) ? $imgTracker : ''?>
<input type="hidden" name="hidObjectId" value="<?=$detail['id']?>">
<input type="hidden" name="hidObjectTitle" value="<?=isset($detail['object_title']) ? b6e($detail['object_title']) : ''?>">
<input type="hidden" name="hidTermId" value="<?=$detail['term_primary']?>">
<div class="wrapper-magazine">
    <article class="fck fck-magazine ui-rail">
        <section>
            <div id="content-body">
                <?= $detail['object_content'] ?>
            </div>

            <div class="author">
                <p><?=$detail['object_author_name']?></p>
            </div>
        </section>
    </article>

    <?php if(!empty($detail['tags'])) : ?>
        <div class="tag-bar">
            <!--Start block tag-->
            <div class="tag">
                <?php if (!empty($detail['tags'])): ?>
                    <?php foreach ($detail['tags'] as $k => $v) : ?>
                        <?php
                        $prefix_tag = PageConstant::PAGE_PREFIX_TAG;
                        $urlTag = renderLink($v['tag_slug'], $prefix_tag).'-'.$v['id'].'.html';
                        $titleTag = $v['tag_name'];
                        ?>
                        <a href="<?=$urlTag?>" title="<?=$titleTag?>"><?=$titleTag?></a>
                    <?php endforeach;?>
                <?php endif;?>
            </div>
            <!--End block tag-->
        </div>
    <?php endif ?>
    <!--related object detail 1 at position left-->
    <?php if (!empty($detail['related_objects'])) :
        $relatedObject = $detail['related_objects'][0];
        $thumbnail = !empty($relatedObject['object_thumbnail'])
            ? echoImageRatio($relatedObject['object_thumbnail'], null,$relatedObject)
            :getImgDefaultTtc();
//        $link = !empty($relatedObject['object_url']) ? $relatedObject['object_url'] :'';
        $link = TtcHelpers::getLinkObject($relatedObject);
        $title = !empty($relatedObject['object_title']) ? $relatedObject['object_title'] :'';
        $excerpt = !empty($relatedObject['object_excerpt']) ? minimizeSentence($relatedObject['object_excerpt'],100) : '';
        ?>
        <div class="block-related">
            <ul>
                <li>
                    <a href="<?= $link?>"><img src="<?= $thumbnail ?>" alt='<?= $title?>'></a>
                    <div class="des">
                        <h3><a href="<?= $link?>" title="<?= $title?>"><?= $title?></a></h3>
                        <p><?= $excerpt?></p>
                    </div>
                </li>
            </ul>
        </div>
    <?php endif;?>
    <!--Start block content detail-->
    <?php echo $this->render('block_comment', ['detail' => $detail]); ?>
    <!--End block comment-->
</div>