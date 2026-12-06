<?php

declare(strict_types=1);

namespace backend\modules\pb\services;

use backend\modules\pb\models\pb\Block;
use common\components\pageblock\BlockParamsCodec;

/**
 * Runs the type specific part of the block form (params(), validate(), hooks) and saves the Block.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class BlockEditor
{
    public function __construct(private readonly BlockTypeResolver $resolver = new BlockTypeResolver())
    {
    }

    /**
     * @return array{block_model: object, block_path: string}
     */
    public function context(Block $block, string $layout = ''): array
    {
        $found = $this->resolver->resolve((string)$block->type, $layout);
        $blockModel = new $found['class']();
        if (!$block->isNewRecord) {
            $blockModel->setParams(BlockParamsCodec::decode($block->params));
        }
        return ['block_model' => $blockModel, 'block_path' => $found['path']];
    }

    # 12062026 Only name (and type on create) are taken from the post; params come from the type class.
    public function submit(Block $block, object $blockModel, array $post): bool
    {
        $block->name = (string)($post['name'] ?? '');
        if ($block->isNewRecord && !empty($post['type'])) {
            $block->type = (string)$post['type'];
        }
        $params = $this->bind($blockModel, $post);
        if (!$block->validate() | !$blockModel->validate()) {
            $this->copyErrors($block, $blockModel);
            return false;
        }
        $blockModel->beforeBlockSave();
        $block->params = BlockParamsCodec::encode($this->collect($blockModel, $params));
        if (!$block->save()) {
            return false;
        }
        $blockModel->afterBlockSave();
        return true;
    }

    private function bind(object $blockModel, array $post): array
    {
        $params = $blockModel->params();
        foreach ($params as $key => $label) {
            $blockModel->$key = $post[$key] ?? null;
        }
        return $params;
    }

    # 12062026 beforeBlockSave() may rewrite values, so params are read back after it ran.
    private function collect(object $blockModel, array $params): array
    {
        $values = [];
        foreach ($params as $key => $label) {
            $values[$key] = $blockModel->$key;
        }
        return $values;
    }

    private function copyErrors(Block $block, object $blockModel): void
    {
        foreach ($blockModel->errors as $key => $messages) {
            $block->addError($key, is_array($messages) ? implode(' ', $messages) : (string)$messages);
        }
    }
}
