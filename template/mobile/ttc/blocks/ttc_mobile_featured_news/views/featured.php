<?php
/**
 * @Quoc Hoi
 * @package ${NAMESPACE}
 * @version 1.0
 */

use template\components\ttc\TtcHelpers;

?>
<?php if (!empty($list)): ?>
    <div class="hightlight">
        <div class="container">
            <!--           ---------------- NOIBAT 1---------------->
            <?php if (!empty($list['nb1'])) : ?>
                <article class="art-feature">
                    <a href="<?= getLink($list['nb1'][0]['object_url']) ?>"
                       title="<?= $list['nb1'][0]['object_title'] ?>" class="thumbs">
                        <img src="<?= !empty($list['nb1'][0]['object_thumbnail'])
                            ? echoImageRatio($list['nb1'][0]['object_thumbnail'], '475')
                            : getImgDefaultTtc() ?>" class="lazy"
                             alt='<?= $list['nb1'][0]['object_title'] ?>'
                        />
                        <?= isset($list['nb1'][0]['term_primary']) && $list['nb1'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-b"></i>' : ''; ?>
                    </a>
                    <h2 class="hasComment" data-linkgetcount="<?= getKeyCountCm($list['nb1'][0]['id']) ?>">
                        <a data-comment="<?= $list['nb1'][0]['id'] ?>"
                           href="<?= getLink($list['nb1'][0]['object_url']) ?>"
                           title="<?= $list['nb1'][0]['object_title'] ?>">
                            <?= $list['nb1'][0]['object_title'] ?>
                        </a>
                    </h2>
                </article>
            <?php endif; ?>
        </div>
    </div>
    <div class="hightlight">
        <div class="container">
            <ul class="list-news">
                <!--                -------------NOI BAT 2--------------------->
                <?php if (!empty($list['nb2'])): ?>
                    <li>
                        <article class="art art-new art-new-b">
                            <a href="<?= getLink($list['nb2'][0]['object_url']) ?>"
                               title="<?= $list['nb2'][0]['object_title'] ?>" class="thumbs">
                                <img src="<?= !empty($list['nb2'][0]['object_thumbnail'])
                                    ? echoImageRatio($list['nb2'][0]['object_thumbnail'], '300')
                                    : getImgDefaultTtc() ?>" class="lazy"
                                     alt='<?= $list['nb2'][0]['object_title'] ?>'
                                />
                            </a>
                            <div class="des">
                                <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($list['nb2'][0]['id']) ?>">
                                    <a href="<?= getLink($list['nb2'][0]['object_url']) ?>"
                                       title="<?= $list['nb2'][0]['object_title'] ?>"
                                       data-comment="<?= $list['nb2'][0]['id'] ?>">
                                        <?= $list['nb2'][0]['object_title'] ?>
                                    </a>
                                </h3>
                                <?php

                                $Term = TtcHelpers::printTermObj($list['nb2'][0]['term_primary']);
                                ?>
                                <a class="link-cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?> - <span
                                            class="day" data-time="<?=$list['nb2'][0]['object_date']?>"></span></a>
                            </div>
                        </article>
                    </li>
                <?php endif; ?>
                <!--                ----------NOIBAT 3------------>
                <?php if (!empty($list['nb3'])) : ?>
                    <?php foreach ($list['nb3'] as $item) : ?>
                        <li>
                            <article class="art art-new">
                                <a href="<?= getLink($item['object_url']) ?>"
                                   title="<?= $item['object_title'] ?>" class="thumbs">
                                    <img src="<?= !empty($item['object_thumbnail'])
                                        ? echoImageRatio($item['object_thumbnail'], '226')
                                        : getImgDefaultTtc() ?>" class="lazy"
                                        alt='<?= $item['object_title'] ?>'
                                    />
                                </a>
                                <div class="des">
                                    <?php
                                    $Term = TtcHelpers::printTermObj($item['term_primary']);
                                    ?>
                                    <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                        <a href="<?= getLink($item['object_url']) ?>"
                                           title="<?= $item['object_title'] ?>"
                                           data-comment="<?= $item["id"] ?>">
                                            <?= $item['object_title'] ?>
                                        </a>
                                    </h3>
                                    <a class="link-cat" href="<?= $Term['slug'] ?>"><?= $Term['name'] ?> - <span
                                                class="day" data-time="<?=$item['object_date']?>"></span></a>
                                </div>
                            </article>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
<!--            <a href="https://cutt.ly/TTC_Lich-2020-TTC" target="_blank"><img style="width:100%" src="https://i.imgur.com/34LKdnC.gif" alt=""/></a>-->
            <!--            ---------------  BIEM HOA --------------->
            <?php if (!empty($list['bh_key'])) : ?>
                <?php foreach ($list['bh_key'] as $key => $item) : ?>
                    <span class="border-m border-style"></span>
                    <div class="title">
                        <h2><i class="icon icon-caricature"></i> <a href="/biem-hoa" title="Biếm họa">Biếm họa</a>
                        </h2>
                    </div>
                    <article class="art-feature mt-15">
                        <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"
                           class="thumbs">
                            <img src="<?= !empty($item['object_thumbnail'])
                                ? echoImageRatio($item['object_thumbnail'], '475')
                                : getImgDefaultTtc() ?>" class="lazy"
                                alt='<?= $item['object_title'] ?>'
                            />
                        </a>
                        <?php if (!empty($item['character_detail'])) : ?>
                            <!--                 ---------CHARRACTER---------->
                            <div class="author-layer-1">
                                <?php
                                $avarta = $item['character_detail']['character_banner_base_url'] . $item['character_detail']['character_avatar_path'];
                                $avarta2 = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $avarta);
                                $mth = date('d/m', (int)$item['character_detail']['created_at']);
                                $time = $day = date(' H:i', (int)$item['character_detail']['created_at']);
                                ?>
                                <a href="<?= $item['character_detail']['character_url'] ?>" title="">
                                    <img src="<?= !empty($avarta2) ? $avarta2 : getImgDefaultTtc() ?>" alt="">
                                    <span>
                                <strong><?= $item['character_detail']['character_name'] ?></strong>
                                  <?= $mth . ' lúc ' . $time ?>
                            </span>
                                </a>
                            </div>
                        <?php endif; ?>
                        <h2 class="hasComment mt-10">
                            <a data-comment="<?= $item['id'] ?>" href="<?= getLink($item['object_url']) ?>"
                               title="<?= $item['object_title'] ?>">
                                <?= $item['object_title'] ?>
                            </a>
                        </h2>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="hightlight hightlight-slide">
        <div class="container">
            <!--            ----- List child Biem hoa -------------->
            <div class="slider single-item-1">
                <?php if (!empty($list['bh_chid'])) : ?>
                    <?php foreach ($list['bh_chid'] as $key => $item) : ?>
                        <div>
                            <article class="art-main">
                                <a href="<?= getLink($item['object_url']) ?>" title="<?= $item['object_title'] ?>"
                                   class="thumbs">
                                    <img src="<?= !empty($item['object_thumbnail'])
                                        ? echoImageRatio($item['object_thumbnail'], '300')
                                        : getImgDefaultTtc() ?>"
                                        alt='<?= $item['object_title'] ?>'
                                    />
                                </a>
                                <?php if (!empty($item['character_detail'])) : ?>
                                    <!--                 ---------CHARRACTER---------->
                                    <div class="author-layer-1">
                                        <?php
                                        $avarta = $item['character_detail']['character_banner_base_url'] . $item['character_detail']['character_avatar_path'];
                                        $avarta2 = preg_replace('/(http.*?\/ttc)(.*)/m', env('VCC_RESIZE_CDN') . '/ttc$2', $avarta);
                                        $mth = date('d/m', (int)$item['character_detail']['created_at']);
                                        $time = $day = date(' H:i', (int)$item['character_detail']['created_at']);
                                        ?>
                                        <a href="<?= $item['character_detail']['character_url'] ?>" title="">
                                            <img src="<?= !empty($avarta2) ? $avarta2 : getImgDefaultTtc() ?>" alt="">
                                            <span>
                                <strong><?= $item['character_detail']['character_name'] ?></strong>
                                  <?= $mth . ' lúc ' . $time ?>
                            </span>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <h3 class="hasComment" data-linkgetcount="<?= getKeyCountCm($item['id']) ?>">
                                    <a data-comment="<?= $item['id'] ?>"
                                       href="<?= getLink($item['object_url']) ?>"
                                       title="<?= $item['object_title'] ?>">
                                        <?= $item['object_title'] ?>
                                    </a>
                                </h3>
                            </article>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<div class="ads-gray">
<!--    <img src="https://i.imgur.com/m2QZSTs.jpg">-->
    <zone id="k1hb8i2p"></zone>
    <script> arfAsync.push("k1hb8i2p");</script>
</div>