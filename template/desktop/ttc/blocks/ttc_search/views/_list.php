<?php
/**
 * @author quocdaijr
 * @time 16:57, 20/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
?>
<?php if (!empty($dataProvider)): ?>
    <?php foreach ($dataProvider as $key => $val): ?>
        <?php echo $this->render('_item',['val' => $val]);?>
    <?php endforeach; ?>
<?php endif; ?>
