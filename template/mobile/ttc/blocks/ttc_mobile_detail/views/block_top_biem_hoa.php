<span class="border-m"></span>
<div class="hightlight">
    <div class="container">
        <div class="block-other bg-gray">
            <div class="title-noborder title-white">
                <h2><a>TOP BIẾM HỌA</a>
                </h2>
            </div>
            <ul class="list-news">
                <?php foreach ($list as $k => $detail) : ?>
                    <?php
                    $objThumbnail = isset($detail['object_thumbnail']) ? echoImageRatio($detail['object_thumbnail'], '226') : getImgDefaultTtc();
                    $objTitle = isset($detail['object_title']) ? $detail['object_title'] : '';
                    ?>
                    <?php if ($k == 0) : ?>
                        <li>
                            <article class="art art-video-new no-border">
                                <a href="<?= getLink($detail['object_url']) ?>" title="<?= $objTitle ?>" class="thumbs">
                                    <img src="<?= $objThumbnail ?>" class="lazy"
                                         alt='<?= $objTitle ?>'
                                    ></a>
                                <div class="des">
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($detail['id']) ?>">
                                        <a href="<?= getLink($detail['object_url']) ?>"
                                           title="<?= $objTitle ?>"
                                           data-comment="<?= $detail['id'] ?>">
                                            <?= $objTitle ?>
                                        </a>
                                    </h3>
                                </div>
                            </article>
                        </li>
                    <?php elseif ($k > 0) : ?>
                        <li>
                            <article class="art art-video-new">
                                <a href="<?= getLink($detail['object_url']) ?>" title="<?= $objTitle ?>" class="thumbs"><img
                                            src="<?= $objThumbnail ?>" class="lazy"></a>
                                <div class="des">
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($detail['id']) ?>">
                                        <a href="<?= getLink($detail['object_url']) ?>"
                                           title="<?= $objTitle ?>"
                                           data-comment="<?= $detail['id'] ?>">
                                            <?= $objTitle ?>
                                        </a>
                                    </h3>
                                </div>
                            </article>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
