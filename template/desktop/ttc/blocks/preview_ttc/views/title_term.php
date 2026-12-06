<?php use template\components\ttc\TtcHelpers;
$slug = q()->get('slug');
$Title = !empty($arrTitle) ? $arrTitle : '';
$patchs= !empty($patch) ? $patch :'';
$childTerm = !empty($child) ? $child : '';
if (!empty($Title)):?>
    <h2 class="title">
        <?=$Title['icon']?>
        <div class="inner-title">
            <h2 class="active"><a href="<?=$Title['link']?>" title=""><?= $Title['name']?></a>
            </h2>
            <ul class="list-cat">
                <?php
                if(!empty($arrli)){
                    foreach ($arrli as $li)
                    {
                        if($childTerm ==$li['slug']){
                            echo '<li class="active"><a href="'.$li['slug'].'" title="'.$li['name'].'">'.$li['name'].'</a></li>';
                        }else{
                            echo '<li><a href="'.$li['slug'].'" title="'.$li['name'].'">'.$li['name'].'</a></li>';
                        }
                    }
                }
                ?>
                <?php if (!empty($list)):?>
                    <?php foreach ($list as $key => $value): ?>
                        <?php $taglink = stripVietnamese($value['tag_link']);?>
                        <li><a href="<?=$taglink?>" title="<?=$value['tag_name']?>"><span style="text-transform: capitalize;"><?=TtcHelpers::printTagName($value['tag_name'])?></span></a></li>
                    <?php endforeach;?>
                <?php endif;?>
            </ul>
        </div>
    </h2>

    <div class="row-1">
        <div class="box-665">
            <article class="art-header">
                <h1><?= $detail['object_title']?></h1>
                <div class="tool-date">
                    <a class="link-cate" href="<?= TtcHelpers::getLinkTermBySlug($term['slug'])?>"><?= getNameTerm($term['name']) ?></a>
                    <span><i class="fa fa-clock-o" aria-hidden="true"></i><?= time_elapsed_string_vi(date('Y-m-d H:i:s', $detail['object_date'])) ?></span>
                </div>
            </article>
        </div>
    </div>
<?php endif; ?>