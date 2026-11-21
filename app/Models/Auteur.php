<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auteur extends Model
{
    protected $fillable = ['name', 'pays'];

    public function livres()
    {
        return $this->hasMany(Livre::class);
    }
}
