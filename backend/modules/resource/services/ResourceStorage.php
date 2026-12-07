<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

/**
 * Where the original files live. Only a local disk implementation exists today;
 * # 12072026 the interface is the seam for an S3 backend later.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
interface ResourceStorage
{
    # 12072026 Moves/copies a local file into the store under a path relative to its root.
    public function put(string $localFile, string $relative): void;

    public function delete(string $relative): void;

    public function path(string $relative): string;

    public function url(string $relative): string;
}
