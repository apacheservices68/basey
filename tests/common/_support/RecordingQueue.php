<?php declare(strict_types=1);

namespace tests\common\_support;

use yii\queue\Queue;

/**
 * Test double for the RabbitMQ queue: keeps pushed jobs in memory so tests can assert on them
 * (and run them by hand) without a broker or a worker.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class RecordingQueue extends Queue
{
    /** @var array<int,string> */
    public array $messages = [];

    protected function pushMessage($message, $ttr, $delay, $priority)
    {
        $this->messages[] = $message;
        return count($this->messages);
    }

    public function status($id)
    {
        return self::STATUS_WAITING;
    }

    /**
     * @return array<int,object> unserialized jobs
     */
    public function jobs(): array
    {
        return array_map(fn (string $m) => $this->serializer->unserialize($m), $this->messages);
    }

    public function clear(): void
    {
        $this->messages = [];
    }
}
