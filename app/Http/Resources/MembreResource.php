<?php

use EmpruntResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Request;
// app/Http/Resources/MembreResource.php

class MembreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'email'    => $this->email,
            'emprunts' => EmpruntResource::collection($this->whenLoaded('emprunts')),
        ];
    }
}