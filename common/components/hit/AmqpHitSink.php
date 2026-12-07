<?php

declare(strict_types=1);

namespace common\components\hit;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

/**
 * RabbitMQ transport of the hit queue (its own queue, separate from the feed queue). Used by the pixel endpoint
 * (publish) and by `hit/listen` (consume).
 *
 * @author Banh Vinh
 */
final class AmqpHitSink implements HitSink
{
    private ?AMQPStreamConnection $connection = null;
    private ?AMQPChannel $channel = null;

    public static function queueName(): string
    {
        return (string)(getenv('HIT_QUEUE') ?: 'hit_counter');
    }

    public function publish(string $json): void
    {
        $this->channel()->basic_publish(new AMQPMessage($json, ['delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT]), '', self::queueName());
    }

    public function channel(): AMQPChannel
    {
        if ($this->channel === null) {
            $this->connection = new AMQPStreamConnection(
                (string)getenv('QUEUE_HOST'), (int)getenv('QUEUE_PORT'), (string)getenv('QUEUE_USER'), (string)getenv('QUEUE_AUTH'), (string)getenv('QUEUE_VHOST'),
            );
            $this->channel = $this->connection->channel();
            $this->channel->queue_declare(self::queueName(), false, true, false, false);
        }
        return $this->channel;
    }

    public function close(): void
    {
        $this->channel?->close();
        $this->connection?->close();
        $this->channel = $this->connection = null;
    }
}
