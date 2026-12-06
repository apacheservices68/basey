<?php
/**
 * Created by QuocHoi.
 * Date: 20/03/2019
 * Time: 09:23
 */
?>

<?php if (!empty($list)) : ?>
    <div class="block-event">
        <h3 class="title-style"><?= $title;?></h3>
        <div class="row">
            <?php foreach ($list as $item) : ?>
                <?php
                $avatar = !empty($item['tag_avatar']) ? json_decode($item['tag_avatar'], true) : [];
                $url = !empty($avatar['url']) ? str_replace('/r/', '/i/s300/', $avatar['url']) : getImgDefaultTtc();
                ?>
                <div class="col-md-4">
                    <article class="art-enter-s art-event"><a href="<?= stripVietnamese($item['tag_link']); ?>" title="<?=$item['tag_name']?>">
                            <img src="<?= $url?>" alt='<?=$item['tag_name']?>'
                            ></a>
                        <h4><a href="<?= stripVietnamese($item['tag_link']); ?>"><?=$item['tag_name']?></a></h4>
                    </article>
                </div>
            <?php endforeach;?>
        </div>
    </div>
<?php endif; ?>
