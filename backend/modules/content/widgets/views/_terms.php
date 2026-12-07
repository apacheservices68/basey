<?php

use common\components\article\TermPriorityLevels;
use common\models\Taxonomy;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;

/**
 * Terms of an article: all terms (chips), the primary term, and the priority of each term.
 * Right-click a chosen term to set its priority (0 = normal, 1..N = priority level).
 *
 * @var yii\web\View $this
 * @var common\models\Article $model
 * @var array[] $terms rows with id and name
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */

$levels = TermPriorityLevels::app();
$taxonomies = Taxonomy::find()->select('name')->indexBy('id')->column();
$state = $model->termFormState();
# 12072026 Terms of every taxonomy, grouped by taxonomy name, so an article keeps showing the terms it already has.
$names = ArrayHelper::map($terms, 'id', 'name', static fn (array $t): string => $taxonomies[$t['taxonomy_id']] ?? (string)$t['taxonomy_id']);
$termsName = Html::getInputName($model, 'terms');
$primaryName = Html::getInputName($model, 'term');
$priorityName = Html::getInputName($model, 'termPriority');
?>
<div class="mb-3 term-picker">
    <label class="form-label" for="article-terms"><?php echo t('backend', 'Terms') ?></label>
    <?php echo Html::hiddenInput($termsName, '') ?>
    <?php echo Select2::widget([
        'name' => $termsName,
        'value' => $state['terms'],
        'data' => $names,
        'options' => ['multiple' => true, 'id' => 'article-terms', 'placeholder' => t('backend', 'No choice')],
        'pluginOptions' => ['allowClear' => true],
    ]) ?>
    <div class="form-text"><?php echo t('backend', 'Right-click a chosen term to set its priority. The star marks the primary term.') ?></div>
</div>
<div class="mb-3 <?php echo $model->hasErrors('term') ? 'has-error' : '' ?>">
    <label class="form-label" for="article-term"><?php echo t('backend', 'Primary term') ?></label>
    <?php echo Html::dropDownList($primaryName, $state['primary'] ?: null, $names, ['id' => 'article-term', 'class' => 'form-select', 'prompt' => t('backend', 'No choice')]) ?>
    <?php echo Html::error($model, 'term', ['class' => 'text-danger small']) ?>
    <?php echo Html::error($model, 'termPriority', ['class' => 'text-danger small']) ?>
</div>
<div id="term-priority-fields">
    <?php foreach ($state['terms'] as $termId) : ?>
        <?php echo Html::hiddenInput($priorityName . "[$termId]", $state['priorities'][$termId] ?? 0, ['data-term' => $termId]) ?>
    <?php endforeach ?>
</div>
<?php
$js = Json::htmlEncode(['name' => $priorityName, 'labels' => $levels->labels()]);
$this->registerJs(<<<JS
(function (cfg) {
    var \$terms = $('#article-terms'), \$primary = $('#article-term'), \$box = $('#term-priority-fields'), \$menu = null;

    function input(id) { return \$box.find('input[data-term="' + id + '"]'); }
    function level(id) { return parseInt(input(id).val(), 10) || 0; }
    function setLevel(id, value) {
        var \$i = input(id);
        if (!\$i.length) { \$i = $('<input type="hidden">').attr({name: cfg.name + '[' + id + ']', 'data-term': id}).appendTo(\$box); }
        \$i.val(value);
    }

    // Select2 4.2 keeps its data in an internal store, not in $(chip).data(); chips are in the same order as select2('data').
    function chips() { return \$terms.next('.select2-container').find('.select2-selection__choice'); }
    function idOf(chip) {
        var item = (\$terms.select2('data') || [])[chips().index(chip)];
        return item ? String(item.id) : null;
    }

    // Chips are rebuilt by select2 on every change, so the star and the priority badge are drawn again afterwards.
    function decorate() {
        chips().each(function () {
            var id = idOf(this);
            if (id === null) { return; }
            var p = level(id), isPrimary = id === String(\$primary.val() || '');
            $(this).find('.tp-mark').remove();
            $('<span class="tp-mark ms-1"></span>').text((isPrimary ? '\u2605 ' : '') + (p > 0 ? 'P' + p : '')).appendTo(this);
        });
    }
    function later() { setTimeout(decorate, 0); }

    function closeMenu() { if (\$menu) { \$menu.remove(); \$menu = null; } }
    function openMenu(id, x, y) {
        closeMenu();
        \$menu = $('<select class="form-select form-select-sm position-fixed shadow" size="' + Object.keys(cfg.labels).length + '" style="z-index:3000;width:auto"></select>');
        $.each(cfg.labels, function (value, label) { \$menu.append($('<option>').val(value).text(label)); });
        \$menu.val(String(level(id))).css({left: x, top: y}).appendTo('body').on('change click', function () {
            setLevel(id, $(this).val());
            closeMenu();
            decorate();
        });
    }

    $(document).on('contextmenu', '.term-picker .select2-selection__choice', function (e) {
        var id = idOf(this);
        if (id === null) { return; }
        e.preventDefault();
        openMenu(id, e.clientX, e.clientY);
    });
    $(document).on('mousedown', function (e) { if (\$menu && !$(e.target).closest(\$menu).length) { closeMenu(); } });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') { closeMenu(); } });

    // The primary term is always one of the chosen terms; removing its chip clears the primary.
    \$primary.on('change', function () {
        var id = String($(this).val() || ''), chosen = (\$terms.val() || []).map(String);
        if (id && chosen.indexOf(id) < 0) { \$terms.val(chosen.concat(id)).trigger('change'); }
        later();
    });
    \$terms.on('select2:unselect', function (e) {
        if (String(e.params.data.id) === String(\$primary.val() || '')) { \$primary.val(''); }
    });
    \$terms.on('change select2:select select2:unselect', later);
    later();
})($js);
JS);
