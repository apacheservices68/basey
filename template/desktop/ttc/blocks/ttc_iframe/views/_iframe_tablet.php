<?php

use template\components\ttc\TtcHelpers;

?>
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
            </h3>
            <?php if (!empty($data['list'][0]['tags'])): ?>
                <div class="outer-tag">
                    <div class="inner">
                        <?php foreach ($data['list'][0]['tags'] as $k => $v) : ?>
                            <a href="<?= TtcHelpers::printTagLink($v['tag_slug'], $v['id']) ?>"
                               title="<?= $v['tag_name'] ?>"><?= TtcHelpers::printTagName($v['tag_name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </article>
    <?php endif; ?>
<?php endif;
?>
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