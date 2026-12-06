<?php
?>
<?php if (!empty($list)) :?>
    <div class="block-event">
        <h3 class="title-style">SỰ KIỆN KHÁC</h3>
        <div class="row">
            <?php foreach ($list as $item) : ?>
                <?php
                $thumbArr = json_decode($item["thumbnail"], true);
                $thumb = !empty($thumbArr['url']) ? str_replace('/r/', '/i/s300/', $thumbArr['url']) : getImgDefaultTtc();
                $link = !empty($item['link']) ? $item['link'] : '';
                ?>
                <div class="col-md-4">
                    <article class="art-enter-s art-event"><a href="<?=$link?>">
                            <img src="<?=$thumb?>" alt='<?=$item['name']?>'></a>
                        <h4><a href="<?= $link ?>"><?=$item['name']?></a></h4>
                    </article>
                </div>
            <?php endforeach;?>
        </div>
    </div>
<?php endif; ?>