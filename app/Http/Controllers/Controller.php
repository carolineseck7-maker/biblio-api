<?php

namespace App\Http\Controllers;
use App\Http\Requests\FormRequestBiblio;
use App\Models\Emprunt;

abstract class Controller
{
    // Common controller logic can be placed here

public function store(FormRequestBiblio $request)
{
    Emprunt::create($request->validated());

    return redirect()->route('emprunts.index')->with('success', 'Emprunt enregistré.');
}
}