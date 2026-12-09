<?php

declare(strict_types=1);

namespace template\desktop\family\blocks;

use common\components\arrangement\ArrangeableBlock;
use common\components\pageblock\BlockParamsCodec;
use template\widgets\BlockRenderTemplateWidget;
use yii\base\Widget;
use yii\helpers\Url;

/**
 * Shared contract of the family blocks: the page-builder reads params()/setParams()/validate()
 * and the hooks, the frontend calls run() with the stored block row.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
abstract class FamilyBlock extends Widget implements ArrangeableBlock
{
    # 12092026 Terms of this site live in their own taxonomy, so "all articles" never mixes in other sites' data.
    public const TAXONOMY_ID = 2;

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

    # 12082026 Blocks that list articles override this; the rest stay locked on the "Xếp trang" screen.
    public function arrangementSlots(): array
    {
        return [];
    }

    public function arrangementTaxonomy(): int
    {
        return self::TAXONOMY_ID;
    }

    /**
     * Hand-picked articles of this block on this page. Missing places are NOT filled automatically.
     *
     * @return array<int,list<array>>|null position => articles, null = the block is automatic
     */
    protected function arranged(): ?array
    {
        $slots = $this->arrangementSlots();
        $pageId = (int)($this->page['id'] ?? 0);
        $blockId = (int)($this->block['id'] ?? 0);
        $picked = $slots && $pageId && $blockId ? z()->dbHelper->getArrangementV2($pageId, $blockId) : null;
        if ($picked === null) {
            return null;
        }
        $result = [];
        foreach ($slots as $position => $capacity) {
            $result[$position] = array_slice($picked[$position] ?? [], 0, $capacity);
        }
        return $result;
    }

    # 12092026 Every block renders through its <id>_block_output.php; extra variants live in views/.
    protected function output(array $data): string
    {
        return $this->render(BlockRenderTemplateWidget::setRenderOutput($this), $data);
    }

    # 12092026 Formatting used by the outputs, as $this->context->articleUrl($item).
    public static function articleUrl(array $article): string
    {
        return Url::to(['/view/index', 'slug' => $article['slug']]);
    }

    public static function termUrl(array $term): string
    {
        return Url::to(['/page/view', 'slug' => $term['slug']]);
    }

    public static function thumbnail(array $article): string
    {
        return empty($article['thumbnail_path']) ? '' : rtrim((string)($article['thumbnail_base_url'] ?? ''), '/') . '/' . $article['thumbnail_path'];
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
