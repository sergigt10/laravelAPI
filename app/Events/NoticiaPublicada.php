<?php

namespace App\Events;

use App\Models\Noticia;
use App\Http\Resources\NoticiaResource;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; // <--- IMPORTANT
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Ell simplement "llança un crit" (l'esdeveniment) dient que ha passat alguna cosa, i altres parts del sistema (com el teu mòbil) reaccionen a aquest crit.
class NoticiaPublicada implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $noticia;

    public function __construct(Noticia $noticia)
    {
        // Passem la notícia pel Resource per tenir el mateix format que l'API
        $this->noticia = (new NoticiaResource($noticia))->resolve();
    }

    public function broadcastOn(): array
    {
        // Emetem en un canal públic anomenat 'noticies'
        return [
            new Channel('noticies'),
        ];
    }
}
