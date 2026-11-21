<?php

use App\Exceptions\FichierErreur;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\Membre;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use LivreResource;
use MembreResource;
// app/Http/Resources/EmpruntResource.php

class EmpruntResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'date_emprunt'          => $this->date_emprunt?->toDateString(),
            'date_retour_prevue'    => $this->date_retour_prevue?->toDateString(),
            'date_retour_effective' => $this->date_retour_effective?->toDateString(),
            'en_cours'              => $this->estEnCours(),
            'livre'                 => new LivreResource($this->whenLoaded('livre')),
            'membre'                => new MembreResource($this->whenLoaded('membre')),
        ];
    }

    public function emprunter(array $data): Emprunt
{
    return DB::transaction(function () use ($data) {
        $membre = Membre::whereKey($data['membre_id'])->lockForUpdate()->firstOrFail();
        $livre  = Livre::whereKey($data['livre_id'])->lockForUpdate()->firstOrFail();

        if ($membre->empruntsEnCours()->count() >= Emprunt::MAX_EN_COURS) {
            throw new FichierErreur(
                'Ce membre a déjà ' . Emprunt::MAX_EN_COURS . ' emprunts en cours.'
            );
        }

        if ($livre->exemplairesDisponibles() <= 0) {
            throw new FichierErreur("Aucun exemplaire de ce livre n'est disponible.");
        }

        $emprunt = Emprunt::create($data);

        $livre->mettreAJourDisponibilite(); // passe à false si plus d'exemplaire

        return $emprunt;
    });
}

public function retourner(Emprunt $emprunt): Emprunt
{
    if (! $emprunt->estEnCours()) {
        throw new FichierErreur('Cet emprunt a déjà été rendu.');
    }

    return DB::transaction(function () use ($emprunt) {
        $emprunt->update(['date_retour_effective' => now()]);

        $emprunt->livre->mettreAJourDisponibilite(); // repasse à true

        return $emprunt;
    });
}
}