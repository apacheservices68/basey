<?php
?>
<div class="block-user">
    <div id="box" class="box-user">

    </div>
    <span class="border-s border-style"></span>
    <nav class="user-tab">
        <ul class="nav nav-tabs tabs-bh tabs-bh-3" id="myTab" role="tablist">
            <li class="nav-item"><a class="nav-link active" id="nav-sen-tab" data-toggle="tab" href="#nav-sen"
                                    role="tab" aria-controls="nav-sen" aria-selected="false">Bài đã duyệt</a></li>
            <li class="nav-item"><a class="nav-link" id="nav-c-tab" data-toggle="tab" href="#nav-c" role="tab"
                                    aria-controls="nav-c" aria-selected="true">Bình luận</a></li>
            <li class="nav-item"><a class="nav-link" id="nav-setu-tab" data-toggle="tab" href="#nav-setu" role="tab"
                                    aria-controls="nav-setu" aria-selected="false">Cài đặt</a></li>
        </ul>
    </nav>
    <div class="tab-content tab-user" id="nav-tabContent">
        <div class="tab-pane fade show active" id="nav-sen" role="tabpanel" aria-labelledby="nav-sent-tab">
            <div class="inner-tab">
                <?php if (!empty($list)): ?>
                    <div class="block-post" data-page="1">
                        <?php foreach ($list as $item): ?>
                            <article class="art-post">
                                <h4><a style="color:#333" href="<?= getLink($item['object_url']) ?>"
                                       title="<?= $item['object_title'] ?>"><?= $item['object_title'] ?></a></h4>
                                <span class="time">Gửi ngày:  <?= date('d.m.y', (int)$item['object_date']); ?></span>
                                <div class="post">
                                    <div class="row">
                                        <figure class="col">
                                            <img src="<?= !empty($item['object_thumbnail']) ? echoImageRatio($item['object_thumbnail'], '720', $item) : '' ?>"
                                                 alt='<?= $item['object_title'] ?>'>
                                        </figure>
                                    </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <div class="tool-bar">
                        <?php if ($hasNextPage === true): ?>
                            <?php
                            $slug = $this->context->page['slug'];
                            $id = (int)q()->get('id');
                            $blockId = $this->context->block['block_id'];
                            $blockName = $this->context->id;
                            $token = Yii::$app->request->getCsrfToken();
                            $tagAppend = '.block-post';
                            ?>
                            <button type="button" onclick="loadMoreAjax(
                                    '<?= $slug ?>','<?= $id ?>', '<?= $blockId ?>', '<?= $blockName ?>', '<?= $token ?>','<?= $tagAppend ?>')"
                                    class="btn-readmore-1">Xem thêm <i aria-hidden="true" class="fa fa-angle-down"></i>
                            </button>
                            <input type="hidden" id="page_number" value="<?= $this->context->page_number ?>">
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="block-post">
                        <div class="alert alert-warning">
                            <strong>Thông báo!</strong> Bạn chưa có Tin bài để hiển thị.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="tab-pane fade" id="nav-c" role="tabpanel" aria-labelledby="nav-c-tab">
            <div class="inner-tab">
                <ul class="list-sort">
                    <li>
                        <span>Ngày</span>
                        <a id="date_down" class="btn-sort active" href="#"><i class="fa fa-angle-down"
                                                                              aria-hidden="true"></i></a>
                        <a id="date_up" class="btn-sort" href="#"><i class="fa fa-angle-up"
                                                                     aria-hidden="true"></i></a>
                    </li>
                    <li>
                        <span>Thích</span>
                        <a id="like_up" class="btn-sort" href="#"><i class="fa fa-angle-down"
                                                                     aria-hidden="true"></i></a>
                        <a id="like_down" class="btn-sort" href="#"><i class="fa fa-angle-up"
                                                                       aria-hidden="true"></i></a>
                    </li>
                </ul>
                <div id="listcm" class="list-cm-1" data-pagecm="1">

                </div>
                <div class="tool-bar">
                    <a href="#" style="color: white;" title="" id="clickmore" class="btn-readmore-1">Xem thêm</a>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="nav-setu" role="tabpanel" aria-labelledby="nav-setup-tab">
            <div id="info" class="inner-tab">

            </div>
        </div>
    </div>
</div>
