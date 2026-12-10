<?php

namespace App\Queue;

use Illuminate\Queue\Connectors\DatabaseConnector;
use Illuminate\Queue\DatabaseQueue;

final class LeadNotificationQueueConnector extends DatabaseConnector
{
    public function connect(array $config): DatabaseQueue
    {
        return new class(
            $this->connections->connection($config['connection'] ?? null),
            $config['table'],
            $config['queue'],
            $config['retry_after'],
            $config['after_commit'],
        ) extends DatabaseQueue
        {
            // TiDB can ignore the row lock when SKIP LOCKED is used.
            protected function getLockForPopping(): bool
            {
                return true;
            }
        };
    }
}
