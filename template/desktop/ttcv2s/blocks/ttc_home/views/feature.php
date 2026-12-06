<?php
if (!empty($data)) : ?>
    <section class="section border-bottom-red">
        <div class="row">
            <div class="col-lg-7 col-lg-65">
                <?php if (!empty($data[0])) :
                    $url = getlink($data[0]['object_url']);
                    $thumb = !empty($data[0]['object_thumbnail']) ? echoImageRatio($data[0]['object_thumbnail'], '720', $data[0]) : getImgDefaultTtc();
                    $thumb_lazy = !empty($data[0]['object_thumbnail']) ? echoImageRatio($data[0]['object_thumbnail'], '15') : getImgDefaultTtc();
                    $mapid = !empty($data[0]['mapping_id']) ? $data[0]['mapping_id'] : $data[0]['id'];
                    ?>
                    <article class="art-2">
                        <a class="thumb" href="<?= $url ?>" title="<?= $data[0]['object_title'] ?>">
                            <img class="lazyload img-4x3" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                                 alt="<?= $data[0]['object_title'] ?>">
                        </a>
                        <div class="des">
                            <ul class="bar">
                                <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                            data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                            </ul>
                            <h1><a href="<?= $url ?>"
                                   title="<?= $data[0]['object_title'] ?>"><?= $data[0]['object_title'] ?></a></h1>
                            <p><?= $data[0]['object_excerpt'] ?></p>
                        </div>
                    </article>
                <?php endif; ?>
                <ul class="list-s">
                    <?php foreach ($data as $key => $val) :
                        $url = getlink($val['object_url']);
                        $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '720', $val) : getImgDefaultTtc();
                        $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                        $mapid = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
                        if ($key > 2) :
                            ?>
                            <li>
                                <article class="art-new-small">
                                    <a class="thumb" href="<?= $url ?>" title="<?= $val['object_title'] ?>">
                                        <img class="lazyload img-1x1" src="<?= $thumb_lazy ?>"
                                             data-original="<?= $thumb ?>" alt="<?= $val['object_title'] ?>">
                                    </a>
                                    <div class="des">
                                        <h5><a href="<?= $url ?>"
                                               title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h5>
                                    </div>
                                </article>
                            </li>
                        <?php endif; endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-5 col-lg-45">
                <?php foreach ($data as $key => $val) :
                    $url = getlink($val['object_url']);
                    $thumb = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '720', $val) : getImgDefaultTtc();
                    $thumb_lazy = !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '15') : getImgDefaultTtc();
                    $mapid = !empty($val['mapping_id']) ? $val['mapping_id'] : $val['id'];
                    if ($key != 0 && $key < 3) :
                        ?>
                        <article class="art-3">
                            <a class="thumb" href="<?= $url ?>" title="<?= $val['object_title'] ?>">
                                <img class="lazyload img-4x3" src="<?= $thumb_lazy ?>" data-original="<?= $thumb ?>"
                                     alt="<?= $val['object_title'] ?>">
                            </a>
                            <div class="des">
                                <ul class="bar">
                                    <li><a href="#" title=""><i class="icon icon-binhluan-d"
                                                                data-linkgetcount="<?= getKeyCountCm($mapid) ?>"></i> </a></li>
                                </ul>
                                <h2><a href="<?= $url ?>"
                                       title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a></h2>
                            </div>
                        </article>
                    <?php endif; endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>