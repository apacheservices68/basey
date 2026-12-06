<?php
use template\mobile\ttc\assets\TtcMobileAssets;

$bundle = TtcMobileAssets::register($this);
array_push($bundle->js, 'js/comment_mobile.js');
?>
<?php echo $content;

