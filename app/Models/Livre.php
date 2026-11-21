<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    protected $fillable = ['titre', 'isbn', 'auteur_id', 'annee_publication', 'nombre_exemplaires'];

    protected $casts = [
    'disponible' => 'boolean',
];

public function mettreAJourDisponibilite(): void
{
    $this->disponible = $this->exemplairesDisponibles() > 0;
    $this->save();
}

    public function auteur()
    {
        return $this->belongsTo(Auteur::class);
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }
}
