<?php if (!empty($data)): ?>
    <?php if (!empty($data['list'])): ?>
        <article class="art art-b">
            <a target="blank" class="thumb"
               href="<?= getLink($data['list'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop1&utm_campaign=tcco"
               title="<?= $data['list'][0]['object_title'] ?>">
                <img src="<?= !empty($data['list'][0]['object_thumbnail']) ? echoImageRatio($data['list'][0]['object_thumbnail'], '626', $data['list'][0]) : getImgDefaultTtc() ?>"
                     alt='<?= $data['list'][0]['object_title'] ?>'
                >
                <?= isset($data['list'][0]['term_primary']) && $data['list'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-big"></i>' : ''; ?>
            </a>
            <h3 class="hasComment" data-id="<?= $data['list'][0]['id'] ?>"
                data-linkgetcount="<?= getKeyCountCm($data['list'][0]['id']) ?>">
                <a target="blank"
                   href="<?= getLink($data['list'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop1&utm_campaign=tcco"
                   title="<?= $data['list'][0]['object_title'] ?>">
                    <?= $data['list'][0]['object_title'] ?>
                </a>
                <!--                <span class="outer-icon"><span class="number">-->
                <? //=getCountCommentByObject($data['list'][0]['id'])?><!--</span><span class="icon">&#61704</span></span>-->
            </h3>
        </article>
    <?php endif; ?>
    <div class="outer-s">
        <?php if (!empty($data['list2'])): ?>
            <?php foreach ($data['list2'] as $val) : ?>
                <article class="art art-s">
                    <a target="blank" class="thumb"
                       href="<?= getLink($val['object_url']) ?>?utm_source=tto&utm_medium=articetop2&utm_campaign=tcco"
                       title="<?= $val['object_title'] ?>">
                        <img src="<?= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475', $val) : getImgDefaultTtc() ?>"
                             alt='<?= $val['object_title'] ?>'
                        >
                        <?= isset($val['term_primary']) && $val['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-big"></i>' : ''; ?>
                    </a>
                    <h3 class="hasComment" data-id="<?= $val['id'] ?>"
                        data-linkgetcount="<?= getKeyCountCm($val['id']) ?>">
                        <a target="blank"
                           href="<?= getLink($val['object_url']) ?>?utm_source=tto&utm_medium=articetop2&utm_campaign=tcco"
                           title="<?= $val['object_title'] ?>">
                            <?= $val['object_title'] ?>
                        </a>
                        <!--            <span class="outer-icon"><span class="number">-->
                        <? //=getCountCommentByObject($val['id'])?><!--</span><span class="icon">&#61704</span></span>-->
                    </h3>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($data['list3'])): ?>
            <article class="art art-s">
                <a target="blank" class="thumb"
                   href="<?= getLink($data['list3'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop3&utm_campaign=tcco"
                   title="<?= $data['list3'][0]['object_title'] ?>">
                    <img src="<?= !empty($data['list3'][0]['object_thumbnail']) ? echoImageRatio($data['list3'][0]['object_thumbnail'], '475', $data['list3']) : getImgDefaultTtc() ?>"
                         alt='<?= $data['list3'][0]['object_title'] ?>'>
                    <?= isset($data['list3'][0]['term_primary']) && $data['list3'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-big"></i>' : ''; ?>
                </a>
                <h3 class="hasComment" data-id="<?= $data['list3'][0]['id'] ?>"
                    data-linkgetcount="<?= getKeyCountCm($data['list3'][0]['id']) ?>">
                    <a target="blank"
                       href="<?= getLink($data['list3'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop3&utm_campaign=tcco"
                       title="<?= $data['list3'][0]['object_title'] ?>">
                        <?= $data['list3'][0]['object_title'] ?>
                    </a>
                </h3>
            </article>
        <?php endif; ?>
    </div>
<?php endif; ?>
<input type="hidden" id="url_input" value="<?= getenv('VCC_HTML_CDN') ?>">
<script>
    $(document).ready(function () {
        var url = $('#url_input').val();
        $('.hasComment').each(function (v) {
            var divcm = $(this);
            var md5 = divcm.attr('data-linkgetcount');
            $.ajax({
                type: 'get',
                url: url + '/' + md5,
                success: function (data) {
                    if (data != 0) {
                        divcm.append(`<span class="outer-icon"><span class="number">` + data + `</span><span class="icon"></span></span>`);
                    }
                },
            });
        });
    });
</script>