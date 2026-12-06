<?php
use template\mobile\ttc\assets\TtcMobileAssets;

$bundle = TtcMobileAssets::register($this);
array_push($bundle->js, 'js/comment.js');
?>
<div class="block-comment">
    <!--        write comment here-->

    <div class="wrapper-cm">
        <div class="plugin-comment">
            <!--                    comment here-->
        </div>
    </div>
</div>