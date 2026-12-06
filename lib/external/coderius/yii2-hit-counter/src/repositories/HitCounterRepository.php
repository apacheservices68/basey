<?php
/**
 * HitCounterRepository 
*/

namespace zyz_external\counter\repositories;

use zyz_external\counter\entities\HitCounter;

class HitCounterRepository{

    public function save(HitCounter $hit): void
    {
        if (!$hit->save()) {
            throw new \RuntimeException('Saving error.');
        }
    }

}