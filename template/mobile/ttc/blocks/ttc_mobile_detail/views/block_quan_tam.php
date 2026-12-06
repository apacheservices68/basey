<div class="ads-gray">
    <!--    <img src="https://i.imgur.com/m2QZSTs.jpg">-->
    <zone id="k1hb8i2p"></zone>
    <script> arfAsync.push("k1hb8i2p");</script>
</div>
<span class="border-m"></span>
<div class="hightlight hightlight-slide">
    <div class="container">
        <div class="title-border">
            <h2><a>CÓ THỂ BẠN QUAN TÂM</a>
            </h2>
        </div>
        <?php if (!empty($list)) : ?>
            <div class="slider single-item-1">
                <?php foreach ($list as $k => $detail) : ?>
                    <?php
                    $objThumbnail = isset($detail['object_thumbnail']) ? echoImageRatio($detail['object_thumbnail'], '300') : getImgDefaultTtc();
                    $objTitle = isset($detail['object_title']) ? $detail['object_title'] : '';
                    ?>
                    <div>
                        <article class="art-main"><a href="<?= getLink($detail['object_url']) ?>"
                                                     title="<?= $objTitle ?>" class="thumbs"><img
                                        src="<?= $objThumbnail ?>"
                                        alt='<?= $objTitle ?>'
                                >
                            </a>
                            <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($detail['id']) ?>">
                                <a href="<?= getLink($detail['object_url']) ?>"
                                   title="<?= $objTitle ?>"
                                   data-comment="<?= $detail['id'] ?>">
                                    <?= $objTitle ?>
                                </a>
                                <!--                        <span class="outer-icon"><span class="number"></span><i class="icon icon-comment"></i></span>-->
                            </h3>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>