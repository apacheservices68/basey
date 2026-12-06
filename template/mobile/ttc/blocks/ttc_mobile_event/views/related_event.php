<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 13/07/19
 * Time: 14:05
 */
?>
<?php if (!empty($list)) : ?>
    <div class="container">
        <div class="title-border">
            <h2 class="title-style">SỰ KIỆN KHÁC</h2>
        </div>
        <ul class="list-video row">
            <?php foreach ($list as $key => $item) :
                $thumbArr = json_decode($item["thumbnail"], true);
                $thumb = !empty($thumbArr['url']) ? str_replace('/r/', '/i/s475/', $thumbArr['url']) : getImgDefaultTtc();
                $link = !empty($item['link']) ? $item['link'] : '';
                ?>
                <li class="col-6">
                    <article class="art-video"><a href="<?= $link ?>" title="<?= $item['name'] ?>" class="thumbs">
                            <img src="<?= $thumb ?>" class="lazy" style=""
                                 alt='<?= $item['name'] ?>'
                            >
                            <?= isset($item['icon'][0]) && $item['icon'][0] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-b"></i>' : null; ?>
                        </a>
                        <div class="des">
                            <h3><a href="<?= $link ?>" title="<?= $item['name'] ?>"><?= $item['name'] ?></a>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
