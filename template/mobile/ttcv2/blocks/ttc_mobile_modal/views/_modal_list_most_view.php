<!--Modal content Propensity-->
<div class="modal modal__aside" id="contentModalMostView">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tin Nổi Bật</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="icon icon-close-popup"></i></button>
            </div>
            <div id="md_noibat" class="modal-body mt-3">

            </div>
        </div>
    </div>
</div>
<?php
$js = <<<JS
     $("#contentModalMostView .modal-body").scroll(function() {
         $(".modal-content .lazyload").lazyload({
                threshold : 200,
            });
    });
  
JS;
$this->registerJS($js, \yii\web\View::POS_END);
?>