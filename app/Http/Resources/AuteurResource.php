<?php
// app/Http/Resources/AuteurResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuteurResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'      => $this->name,
            'pays'     => $this->pays,
            'livres'     => LivreResource::collection($this->whenLoaded('livres')),
        ];
    }
}