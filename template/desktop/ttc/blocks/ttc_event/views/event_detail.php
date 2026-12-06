<?php if (!empty($detail)) :?>
    <?php
        $thumbArr = json_decode($detail["thumbnail"], true);
        $thumb = !empty($thumbArr['url']) ? str_replace('/r/', '/i/s1000/', $thumbArr['url']) : getImgDefaultTtc();
    ?>
    <h3 class="title-style">SỰ KIỆN</h3>
    <div class="banner-event" style="background: url(<?=$thumb?>) center no-repeat; background-size: cover;">
    </div>
    <h1 class="title-event"><?= $detail['name']?></h1>
<?php endif; ?>