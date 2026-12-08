<?php

declare(strict_types=1);

namespace common\components\arrangement;

/**
 * A block whose articles can be picked by hand on the "Xếp trang" screen.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
interface ArrangeableBlock
{
    /**
     * @return array<int,int> position ("nổi bật" 1, 2, 3) => capacity; [] = this block cannot be arranged
     */
    public function arrangementSlots(): array;

    # 12082026 Taxonomy the editor picks articles from.
    public function arrangementTaxonomy(): int;
}
