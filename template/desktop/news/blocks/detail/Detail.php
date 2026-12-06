<?php

namespace template\desktop\news\blocks\detail;

use common\components\data\ConstantDefine;
use lib\single\ZyzHelpers;
use yii\base\Exception;
use yii\base\Widget;

class Detail extends Widget
{
    //Do not delete these attr block, page and errors
    public $id = 'detail';
    public $block = null;
    public $errors = array();
    public $page = null;
    public $layout_asset = '';
    public $assets = '';

    public $choice;
    public $number; // number of relate article will be display
    public $viewFile = null;
    /**
     * @var mixed
     */
    public $visible = true;
    const NUMBER_OF_RELATE = 6;

    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->choice = isset($params['choice']) ? $params['choice'] : '';
        $this->number = isset($params['number']) ? $params['number'] : self::NUMBER_OF_RELATE;
        $this->viewFile = isset($params['viewFile']) ? $params['viewFile'] : null;
    }

    public function getPages()
    {
        return array($this->page, $this->block);
    }

    /**
     * @return string|void|null
     */
    public function run()
    {
        if ($this->visible) {
            return $this->renderContent();
        }
        return null;
    }


    /**
     * @return string
     */
    public function detectViews()
    {
        return ($this->viewFile == null || $this->viewFile == '-1') ? $this->viewPath . '/' . $this->page['layout'] . '.php' : $this->viewPath . '/' . $this->viewFile;
    }


    /**
     *
     */
    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params = b6d($this->block['params']);
            $this->setParams($params);
            $slug = stringWOnly(q()->get('slug'));
            $content = self::getContent($slug);
            // Get relate news
            $content['related_articles'] = $this->getRelatedObjects($content);
            $content['msv_articles'] = $this->getMsv();
            echo $this->renderFile($this->detectViews(), ['data' => $content]);
        } else {
            echo '';
        }
    }

    /**
     * @return array
     */
    protected function getMsv()
    {
        $key = ConstantDefine::run('mostview', 'prior', ['id' => 0]);
        return getListBySingleKey($key, 9);
    }

    /**
     * @param $data
     * @return array|false
     */
    protected function getRelatedObjects($data)
    {
        $primaryTerm = null;
        foreach ($data['term'] as $term) {
            if ($term['data'] == 1) {
                $primaryTerm = $term['id'];
                break;
            }
        }
        $key = ConstantDefine::run('attribute', 'term', ['id' => $primaryTerm, 'prior' => 0]);
        return getListByKey($key);
    }

    /**
     * @param $slug
     * @return mixed
     */
    protected function getContent($slug)
    {
        $key = ConstantDefine::run('element', null, ['detail' => $slug, 'type' => 'slug']);
        return z()->cache->get($key);
    }

    /**
     * Custom validators
     */
    public function validate(): bool
    {
        return true;
    }

    /**
     * @return array
     */
    public function params(): array
    {
        return [
            'choice'   => t('template', 'Choice'),
            'number'   => t('template', 'Number'),
            'viewFile' => t('template', 'View Files'),
        ];
    }

    /**
     *
     */
    public function beforeBlockSave(): bool
    {
        return true;
    }


    /**
     * @return bool
     */
    public function afterBlockSave(): bool
    {
        return true;
    }
}