<?php

declare(strict_types=1);

namespace common\components\hit;

/**
 * Where an accepted hit goes (RabbitMQ in production, an array in tests).
 *
 * @author Banh Vinh
 */
interface HitSink
{
    public function publish(string $json): void;
}
