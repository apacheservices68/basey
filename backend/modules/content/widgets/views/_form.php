<?php

use trntv\filekit\widget\Upload;
use kartik\datetime\DateTimePicker;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\web\JsExpression;
use rmrevin\yii\fontawesome\FAS;

/**
 * @var yii\web\View $this
 * @var common\models\Article $model
 * @var common\models\ArticleCategory[] $categories
 */
?>

<?php $form = ActiveForm::begin([
    'enableClientValidation' => false,
    'enableAjaxValidation'   => true,
]) ?>
<div class="row">
	<div class="col-sm-8">
		<div class="card">
			<div class="card-body">
                <?php echo $form->errorSummary($model) ?>

                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'excerpt')->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'slug')
                    ->hint(Yii::t('backend', 'If you leave this field empty, the slug will be generated automatically'))
                    ->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'category_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $categories,
                    'id',
                    'title'
                ), ['prompt' => t('backend', 'No choice')])->hint(t('backend', 'Optional legacy category. Prefer the terms on the right.')) ?>

                <?php /*echo $form->field($model, 'body')->widget(
                \yii\imperavi\Widget::class,
                [
                    'plugins' => ['fullscreen', 'fontcolor', 'video'],
                    'options' => [
                        'minHeight' => 400,
                        'maxHeight' => 400,
                        'buttonSource' => true,
                        'convertDivs' => false,
                        'removeEmptyTags' => true,
                        'imageUpload' => Yii::$app->urlManager->createUrl(['/file/storage/upload-imperavi']),
                    ],
                ]
            )*/ ?>
                <?php
                # 12072026 The editor shows full URLs; the model saves them back as domain-free paths.
                # 12072026 The editor edits `content`; legacy rows without it fall back to `body`.
                $model->content = \common\components\resource\ResourceUrlCodec::default()->expand($model->html());
                echo \lib\components\editor\froalar\FroalarEditorWidget::widget([
                    'model'         => $model,
                    'attribute'     => 'content',
                    'options'       => [
                        // html attributes
                        'id' => 'content'
                    ],
                    'clientOptions' => [
                        'toolbarInline'       => false,
                        'height'              => 700,
                        'theme'               => 'royal', //optional: dark, red, gray, royal
                        'language'            => 'vi', // optional: ar, bs, cs, da, de, en_ca, en_gb, en_us ...
                        'imageUploadParam'    => 'file',
                        'imageUploadURL'      => Yii::$app->urlManager->createUrl(['/file/storage/upload-imperavi']),
                        'imageManagerLoadURL' => env('API_HOST_INFO') . env('FILE_STORAGE_MANAGER_ALIAS'),
                        'toolbarButtons'      => ['bold', 'italic', 'underline', 'strikeThrough', 'subscript', 'superscript', 'fontFamily',
                                                  'fontSize', '|', 'color', 'specialCharacters', '|', 'paragraphFormat', 'align', 'formatOL',
                                                  '|', 'resourceLibrary', 'insertVideo', 'insertImage', 'getPDF', 'fontAwesome',
                                                  'formatUL', 'outdent', 'indent', '-', 'insertLink', 'insertTable',
                                                  '|', 'quote', 'insertHR', 'undo', 'redo', 'clearFormatting', 'selectAll', 'html', 'embedly',
                                                  'backgroundColor'],
                        'quickInsertButtons'  => ['image', 'video', 'embedly', 'table'],
                    ]
                ]);
                ?>

                <?php # 12072026 Thumbnail: pick from the Resource tool (preferred) or use the internal filekit upload below. ?>
                <div class="rs-thumb mb-3">
                    <label class="form-label"><?php echo t('backend', 'Thumbnail from Resource'); ?></label><br>
                    <?php echo Html::activeHiddenInput($model, 'thumbnailResource'); ?>
                    <img src="<?php echo Html::encode($model->thumbnail_path ? rtrim((string)$model->thumbnail_base_url, '/') . '/' . $model->thumbnail_path : ''); ?>" alt="" style="max-width:220px;max-height:140px" <?php echo $model->thumbnail_path ? '' : 'hidden'; ?>>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-rs-thumb><?php echo t('backend', 'Choose image'); ?></button>
                </div>

                <?php echo $form->field($model, 'thumbnail')->widget(
                    Upload::class,
                    [
                        'url'             => ['/file/storage/upload'],
                        'maxFileSize'     => 5000000, // 5 MiB,
                        'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png)$/i'),
                    ]
                ) ?>

                <?php echo $form->field($model, 'attachments')->widget(
                    Upload::class,
                    [
                        'url'              => ['/file/storage/upload'],
                        'sortable'         => true,
                        'maxFileSize'      => 10000000, // 10 MiB
                        'maxNumberOfFiles' => 10,
                    ]
                ) ?>

                <?php echo $form->field($model, 'view')->textInput(['maxlength' => true])->label(t('common', 'Article View')) ?>

                <?php echo $form->field($model, 'status')->checkbox() ?>

				<div class="border border-secondary rounded p-1" style="width:320px">
                    <?php echo $form->field($model, 'published_at')->widget(
                        DateTimePicker::class,
                        [
                            'type'          => DateTimePicker::TYPE_INLINE,
                            'pluginOptions' => [
                                'format'       => 'yyyy-mm-dd HH:mm:ss',
                                'showMeridian' => true,
                                'todayBtn'     => true,
                            ]
                        ]
                    ) ?>
				</div>
			</div>
			<div class="card-footer">
                <?php echo Html::submitButton(
                    $model->isNewRecord ? FAS::icon('save') . ' ' . t('backend', 'Create') : FAS::icon('save') . ' ' . Yii::t('backend', 'Save Changes'),
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
                ) ?>
			</div>

            <?php # 12072026 The resource picker (editor button + dialog) lives in picker.js; the old inline script needed jQuery's .tab()/.modal() and died on Bootstrap 5. ?>
            <?php \backend\modules\resource\asset\ResourcePickerAsset::register($this); ?>

		</div>
	</div>
	<div class="col-sm-4">
		<div class="card">
			<div class="card-footer">
				<!--                <h5 class="card-title">Special title treatment</h5>-->
				<!--                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>-->
                <?php echo Html::submitButton(
                    $model->isNewRecord ? FAS::icon('save') . ' ' . t('backend', 'Create') : FAS::icon('save') . ' ' . Yii::t('backend', 'Save Changes'),
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
                ) ?>
			</div>
		</div>
		<div class="card">
			<div class="card-body">
				<h5 class="card-title">SEO</h5>
				<br>
                <?php echo $form->field($model, 'seo_title')->textInput(['maxlength' => 120])->hint(t('backend', 'Empty = article title')) ?>
                <?php echo $form->field($model, 'description')->textarea(['rows' => 3, 'maxlength' => 320])->hint(t('backend', 'Meta description, about 160 characters')) ?>
                <?php echo $form->field($model, 'keyword')->textInput(['maxlength' => 255])->hint(t('backend', 'Separate keywords with commas')) ?>
                <?php echo $form->field($model, 'seo_image')->textInput(['maxlength' => 1024])->hint(t('backend', 'Share image URL (og:image). Empty = thumbnail')) ?>
			</div>
		</div>
		<div class="card">
			<div class="card-body">
				<h5 class="card-title"><?php echo t('backend', 'Utilities'); ?></h5>
				<br>
                <?php echo $form->field($model, 'terms')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $terms,
                    'id',
                    'name'
                ), ['prompt' => t('backend', 'No choice'), 'multiple' => true]) ?>
                <?php echo $form->field($model, 'term')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $terms,
                    'id',
                    'name'
                ), ['prompt' => t('backend', 'No choice')]) ?>

                <?php echo $form->field($model, 'views')->input('number', ['min' => 0]) ?>
                <?php echo $form->field($model, 'priority')->dropDownList(\common\components\data\ConstantDefine::getAvailablePriorities(), ['prompt' => t('backend', 'No choice')]) ?>

                <?php echo $form->field($model, 'tagNames')->widget(\lib\external\selectize\SelectizeTextInput::class, [
                    // calls an action that returns a JSON object with matched
                    // tags
                    'loadUrl'       => ['tag/list'],
                    'options'       => ['class' => 'form-control'],
                    'clientOptions' => [
                        'plugins'     => ['remove_button'],
                        'valueField'  => 'name',
                        'labelField'  => 'name',
                        'searchField' => ['name'],
                        'create'      => true,
                    ],
                ])->hint(t('backend', 'Use commas to separate tags')) ?>
                <?php echo $form->field($model, 'type')->dropDownList(\common\components\data\ConstantDefine::getAvailableContentType(), ['prompt' => '']) ?>
				<!--                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>-->
			</div>
		</div>
	</div>
</div>
<?php echo $this->render('_resource', []); ?>
<?php ActiveForm::end() ?>
