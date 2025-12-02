<?php

namespace App\Events;

use App\Models\Producto;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class StockActualizado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Producto $producto,
        public ?string $action = 'updated',
        public ?int $userId = null,
        public ?string $sessionId = null
    ) {
        $this->userId = $userId ?? Auth::id();
        $this->sessionId = $sessionId ?? session()->getId();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): Channel
    {
        return new Channel('panel-stock');
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'stock.actualizado';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'action' => $this->action,
            'user_id' => $this->userId,
            'session_id' => $this->sessionId,
            'id' => $this->producto->id,
            'nombre' => $this->producto->nombre,
            'descripcion' => $this->producto->descripcion,
            'stock' => $this->producto->stock,
            'precio' => $this->producto->precio,
            'updated_at' => $this->producto->updated_at->toDateTimeString(),
        ];
    }
}
