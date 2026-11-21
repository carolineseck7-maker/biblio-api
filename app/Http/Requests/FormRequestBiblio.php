<?php

namespace App\Http\Requests;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FormRequestBiblio extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match (true) {
            $this->routeIs('auteurs.*')  => $this->reglesAuteur(),
            $this->routeIs('livres.*')   => $this->reglesLivre(),
            $this->routeIs('membres.*')  => $this->reglesMembre(),
            $this->routeIs('emprunts.*') => $this->reglesEmprunt(),
            default                      => [],
        };
    }

    private function reglesAuteur(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'pays'       => ['nullable', 'string'],
        ];
    }

    private function reglesLivre(): array
    {
        return [
            'titre'     => ['required', 'string', 'max:255'],
            'isbn'      => ['required','string','max:20',],
            'auteur_id' => ['required', 'exists:auteurs,id'],
            'annee_publication' => ['required', 'integer', 'min:1000', 'max:9999'],
            'nombre_exemplaires' => ['required', 'integer', 'min:1'],
            'est_disponible' => ['required', 'boolean'],
        ];
    }

    private function reglesMembre(): array
    {
        return [
            'name'    => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email'],
            'matricule' => ['required', 'string', 'max:20'],
        ];
    }

    private function reglesEmprunt(): array
    {
        return [
            'livre_id' => [
    'required',
    'exists:livres,id',
    function (string $attribute, mixed $value, \Closure $fail) {
        // Si on enregistre un retour, pas de vérification
        if ($this->filled('date_retour_effective')) {
            return;
        }

        $livre = Livre::find($value);
        if (!$livre) {
            return; // 'exists' gère déjà ce cas
        }

        $emprunt = $this->route('emprunt');

        $enCours = Emprunt::where('livre_id', $value)
            ->whereNull('date_retour_effective')
            ->when($emprunt, fn ($q) => $q->where('id', '!=', $emprunt->id ?? $emprunt))
            ->count();

        if ($enCours >= $livre->nombre_exemplaires) {
            $fail('Aucun exemplaire de ce livre n\'est disponible.');
        }
    },
        'membre_id'             => ['required', 'exists:membres,id'],
        'date_emprunt'          => ['required', 'date', 'before_or_equal:today'],
        'date_retour_effective' => ['nullable', 'date', 'after_or_equal:date_emprunt'],
    ],
        ];
    }

    public function messages(): array
    {
        return [
            'livre_id.unique' => 'Ce livre est déjà emprunté.',
        ];
    }
}