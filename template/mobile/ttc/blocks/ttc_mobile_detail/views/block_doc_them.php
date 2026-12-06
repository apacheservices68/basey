<?php $layout_asset = $this->context->layout_asset; ?>
    <!-- /#modal cooment-->
<?php if (isset($list) && count($list) > 0) : ?>
    <div id="modalReadmore" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
         class="modal fade">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h2>Xem Thêm</h2>
                    <ul class="list-news">
                        <?php foreach ($list as $key => $value) : ?>
                            <?php
                            $objThumbnail = isset($value['object_thumbnail']) ? echoImageRatio($value['object_thumbnail'], '475') : getImgDefaultTtc();
                            $objTitle = isset($value['object_title']) ? $value['object_title'] : '';
                            ?>
                            <li>
                                <article class="art-main"><a href="<?php echo getLink($value['object_url']) ?>"
                                                             title="<?= $objTitle ?>" tabindex="0" class="thumbs"><img
                                                src="<?= $objThumbnail ?>" alt='<?= $objTitle ?>'></a>
                                    <h3 class="hasComment" style="line-height: 1.6"
                                        data-linkgetcount="<?= getKeyCountCm($value['id']) ?>">
                                        <a href="<?= getLink($value['object_url']) ?>"
                                           title="<?= $objTitle ?>" tabindex="0"
                                           data-comment="<?= $value['id'] ?>">
                                            <?= $objTitle ?>
                                        </a>
                                        <!--                                            <span class="outer-icon"><span class="number"></span><i class="icon icon-comment"></i></span>-->
                                    </h3>
                                </article>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>