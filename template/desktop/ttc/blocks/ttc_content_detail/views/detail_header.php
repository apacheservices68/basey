<?php
/**
 * @author quocdaijr
 * @time 09:34, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
use template\components\ttc\TtcHelpers;
?>
<?php
$termName = !empty($term['name']) ? getNameTerm($term['name']) : '';
$termLink = !empty($term['slug']) ? TtcHelpers::getLinkTermBySlug($term['slug']) : '';
$_termLink = preg_replace('/\/.*\//m', '/', $termLink);
?>
<div class="row-1">
    <div class="box-665">
        <article class="art-header">
            <h1><?= $detail['object_title']?></h1>
            <div class="tool-date">
                <a class="link-cate" href="<?= $_termLink?>"><?= $termName?></a>
                <span id="timeago" data-time="<?=$detail['object_date']?>"><i class="fa fa-clock-o"  hidTime="<?=$detail['object_date']?>" aria-hidden="true"></i></span>
            </div>
        </article>
<!--        <span class="line-border"></span>-->
    </div>
</div>

