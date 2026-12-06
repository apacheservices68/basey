<?php
use template\components\ttc\TtcHelpers;
$contentAdsCenter = TtcHelpers::nv_ads_mid_content($content,'k8im1701');
$contentAds = TtcHelpers::nv_ads_last_content($contentAdsCenter,'k8im1zee');
?>

<div class="detail-image-outer" id="content">
    <?=$contentAds?>
</div>
