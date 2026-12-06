<?php
namespace lib\extender\trntv\datetime;

use lib\extender\trntv\datetime\asset\MyDateTimeAsset;
use trntv\yii\datetime\assets\DateTimeAsset;
use yii\helpers\Html;
use yii\helpers\Json;

class DateTimeWidget extends \trntv\yii\datetime\DateTimeWidget
{
    protected function registerJs()
    {
        MyDateTimeAsset::register($this->getView());
        $clientOptions = Json::encode($this->clientOptions);
        $this->getView()->registerJs("$('#{$this->containerOptions['id']}').datetimepicker({$clientOptions})");

        if (!empty($this->clientEvents)) {
            $js = [];
            foreach ($this->clientEvents as $event => $handler) {
                $js[] = "jQuery('#{$this->containerOptions['id']}').on('$event', $handler);";
            }
            $this->getView()->registerJs(implode("\n", $js));
        }
    }

    /**
     * @return string
     */
    protected function renderInputAddon()
    {
        $content = [];
        if (!array_key_exists('class', $this->inputAddonOptions)) {
            Html::addCssClass($this->inputAddonOptions, 'input-group-addon input-group-append');
        }
        if (!array_key_exists('style', $this->inputAddonOptions)) {
            Html::addCssStyle($this->inputAddonOptions, ['cursor' => 'pointer']);
        }
        $content[] = Html::beginTag('div', $this->inputAddonOptions);
        if ($this->inputAddonContent) {
            $content[] = $this->inputAddonContent;
        } else {
            $content[] = Html::tag('button', '<i class="fa fa-calendar" aria-hidden="true"></i>', ['class' => 'btn btn-default','type' => 'button']);
        }
        $content[] = Html::endTag('div');

        return implode("\n", $content);
    }
}