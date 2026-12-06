<?php

declare(strict_types=1);

namespace template\desktop\family\blocks;

use common\components\pageblock\BlockParamsCodec;
use yii\base\Widget;

/**
 * Shared contract of the family blocks: the page-builder reads params()/setParams()/validate()
 * and the hooks, the frontend calls run() with the stored block row.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
abstract class FamilyBlock extends Widget
{
    # 12062026 Names below are the contract used by BlockRenderTemplateWidget and the backend form.
    public $id = '';
    public $block = null;
    public $errors = [];
    public $page = null;
    public $layout_asset = '';
    public $visible = true;

    /**
     * @return array<string,string> param name => label; every name must be a public property.
     */
    abstract public function params(): array;

    abstract protected function renderBlock(): string;

    public function setParams($params): void
    {
        foreach (array_keys($this->params()) as $name) {
            if (is_array($params) && array_key_exists($name, $params)) {
                $this->$name = $params[$name];
            }
        }
    }

    /**
     * Subclasses reset errors, add their own with addError() and return !hasErrors().
     */
    public function validate(): bool
    {
        $this->errors = [];
        return true;
    }

    # 12062026 Widgets are not Models; BlockEditor copies $errors (name => messages) onto the form.
    public function addError(string $attribute, string $message): void
    {
        $this->errors[$attribute][] = $message;
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }

    public function beforeBlockSave(): void
    {
    }

    public function afterBlockSave(): void
    {
    }

    public function run()
    {
        if (!$this->visible || empty($this->block)) {
            return '';
        }
        $this->setParams(BlockParamsCodec::decode($this->block['params'] ?? ''));
        return $this->renderBlock();
    }
}
