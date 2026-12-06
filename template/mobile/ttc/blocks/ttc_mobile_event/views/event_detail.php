<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 13/07/19
 * Time: 14:05
 */

if (!empty($detail)) :?>
    <?php
        $thumbArr = json_decode($detail["thumbnail"], true);
        $thumb = !empty($thumbArr['url']) ? str_replace('/r/', '/i/s475/', $thumbArr['url']) : getImgDefaultTtc();
    ?>
    <div class="container">
        <div class="title-border">
            <h2><a href="#>" title="Hài hước">Sự kiện</a>
            </h2>
        </div>
        <article class="art-main" style="margin-left: -15px; margin-right: -15px"><a href="#" title="" class="thumbs">
                <img src='<?= $thumb ?>' class="lazy"
                    alt='<?= $detail['name']?>'
                >
            </a>
        </article>

        <h4 class="title-event"><?= $detail['name']?></h4>
    </div>

<?php endif; ?>


