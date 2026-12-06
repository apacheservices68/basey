<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 11:04
 */

$uper_slug =mb_strtoupper(q()->get('pslug'),"UTF-8" );
?>
<h1 class="title-event"><?= !empty($tag_name['tag_name']) ? $tag_name['tag_name'] : $uper_slug?></h1>

