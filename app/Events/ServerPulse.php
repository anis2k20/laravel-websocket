<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class ServerPulse implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets;

    /**
     * Create a new event instance.
     */
    public function __construct(public int $value)
    {
        //
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('pulse-tracker')
        ];
    }

    public function broadcastAs(): string
    {
        return 'pulse.updated';
    }
}

