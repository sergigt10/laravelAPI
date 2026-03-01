<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Ell simplement "llança un crit" (l'esdeveniment) dient que ha passat alguna cosa, i altres parts del sistema (com el teu mòbil) reaccionen a aquest crit.
class NoticiaEsborrada implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $id;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function broadcastOn(): array
    {
        return [new Channel('noticies')]; // El mateix canal que l'altre
    }
}
