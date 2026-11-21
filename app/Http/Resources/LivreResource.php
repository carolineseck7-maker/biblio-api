<?php

use App\Http\Resources\AuteurResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Request;
// app/Http/Resources/LivreResource.php

class LivreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                      => $this->id,
            'titre'                   => $this->titre,
            'isbn'                    => $this->isbn,
            'nombre_exemplaires'      => $this->nombre_exemplaires,
            'est_disponible'          => $this->est_disponible,
            'auteur'                  => new AuteurResource($this->whenLoaded('auteur')),
        ];
    }
}