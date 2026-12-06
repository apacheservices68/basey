<?php if (!empty($data)): ?>
    <?php if (!empty($data['list'])): ?>
        <article class="art art-b">
            <a class="thumb"
               href="<?= getLink($data['list'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop1&utm_campaign=tcco"
               target="_blank" title="<?= $data['list'][0]['object_title'] ?>">
                <img src="<?= !empty($data['list'][0]['object_thumbnail']) ? echoImageRatio($data['list'][0]['object_thumbnail'], '626', $data['list'][0]) : getImgDefaultTtc() ?>"
                     alt='<?= $data['list'][0]['object_title'] ?>'>
                <?= isset($data['list'][0]['term_primary']) && $data['list'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-big"></i>' : ''; ?>
            </a>
            <h3 class="hasComment" data-id="<?= $data['list'][0]['id'] ?>"
                data-linkgetcount="<?= getKeyCountCm($data['list'][0]['id']) ?>">
                <?= isset($data['list'][0]['term_primary']) && $data['list'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon-title-type icon-video"></i>' : '<i class="ico news-type-image"></i>'; ?>
                <a href="<?= getLink($data['list'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop1&utm_campaign=tcco"
                   title="<?= $data['list'][0]['object_title'] ?>"><?= $data['list'][0]['object_title'] ?></a>
            </h3>
            <p><?= minimizeSentence($data['list'][0]['object_excerpt'], 100) ?></p>
        </article>
    <?php endif; ?>
    <div class="outer-s">
        <?php if (!empty($data['list2'])): ?>
            <article class="art art-s">
                <div class="outer-left">
                    <a class="thumb"
                       href="<?= getLink($data['list2'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop2&utm_campaign=tcco"
                       target="_blank" title="<?= $data['list2'][0]['object_title'] ?>">
                        <img src="<?= !empty($data['list2'][0]['object_thumbnail']) ? echoImageRatio($data['list2'][0]['object_thumbnail'], '475', $data['list2'][0]) : getImgDefaultTtc() ?>"
                             alt='<?= $data['list2'][0]['object_title'] ?>'
                        <?= isset($data['list2'][0]['term_primary']) && $data['list2'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-big"></i>' : ''; ?>
                    </a>
                </div>
                <h3 class="hasComment" data-id="<?= $data['list2'][0]['id'] ?>"
                    data-linkgetcount="<?= getKeyCountCm($data['list2'][0]['id']) ?>">
                    <?= isset($data['list2'][0]['term_primary']) && $data['list2'][0]['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon-title-type icon-video"></i>' : '<i class="ico news-type-image"></i>'; ?>
                    <a href="<?= getLink($data['list2'][0]['object_url']) ?>?utm_source=tto&utm_medium=articetop2&utm_campaign=tcco"
                       title="<?= $data['list2'][0]['object_title'] ?>"><?= $data['list2'][0]['object_title'] ?></a>
                </h3>
            </article>
        <?php endif; ?>
        <?php if (!empty($data['list3'])): ?>
            <?php foreach ($data['list3'] as $key => $val) : ?>
                <?php $num = (int)($key + 3); ?>
                <article class="art art-s">
                    <div class="outer-left">
                        <a class="thumb"
                           href="<?= getLink($val['object_url']) ?>?utm_source=tto&utm_medium=articetop<?= $num ?>&utm_campaign=tcco"
                           target="_blank" title="<?= getLink($val['object_title']) ?>">
                            <img src="<?= !empty($val['object_thumbnail']) ? echoImageRatio($val['object_thumbnail'], '475', $val) : getImgDefaultTtc() ?>"
                                 alt='<?= $val['object_title'] ?>'>
                            <?= isset($val['term_primary']) && $val['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon icon-video-big"></i>' : ''; ?>
                        </a>
                    </div>
                    <h3 class="hasComment" data-id="<?= $val['id'] ?>"
                        data-linkgetcount="<?= getKeyCountCm($val['id']) ?>">
                        <?= isset($val['term_primary']) && $val['term_primary'] == getenv('TTC_TERM_VIDEO') ? '<i class="icon-title-type icon-video"></i>' : '<i class="ico news-type-image"></i>'; ?>
                        <a href="<?= getLink($val['object_url']) ?>?utm_source=tto&utm_medium=articetop<?= $num ?>&utm_campaign=tcco"
                           title="<?= $val['object_title'] ?>"><?= $val['object_title'] ?></a>
                    </h3>
                </article>
            <?php endforeach; ?>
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