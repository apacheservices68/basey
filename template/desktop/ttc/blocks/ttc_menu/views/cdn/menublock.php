<?php
echo $content;
?>
<?php
$js = <<<JS
    $(document).ready(function() {
        let slug = window.location.pathname;
        const regex = /(\/ttc\/)(.*?)\/(.*)/gm;
        const result = slug.replace(regex, `/$2`);
        if(slug=='/'){
          $('.header-menu li a[href="/"]').parents().addClass('active');
        }
        if(result=='/tin-tuc'){
            $('.header-menu li active').removeClass('active');
            $('.header-menu li a[href="/tin-tuc"]').parents().addClass('active');
        }else if(result=='/biem-hoa'){
            $('.header-menu li active').removeClass('active');
            $('.header-menu li a[href="/biem-hoa"]').parents().addClass('active');
        }else if(result=='/video') {
             $('.header-menu li active').removeClass('active');
             $('.header-menu li a[href="/video"]').parents().addClass('active');
        } 
    });
JS;
$this->registerJs($js,\yii\web\View::POS_END);
?>
