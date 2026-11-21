<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormRequestBiblio;
use App\Http\Resources\AuteurResource;
use App\Models\Auteur;
use App\Services\AuteurService;

class AuteurController extends Controller
{
    public function __construct(private AuteurService $service) {}

    public function index()
    {
        return AuteurResource::collection(Auteur::paginate(15));
    }

    public function store(FormRequestBiblio $request)
    {
        $auteur = Auteur::create($request->validated());

        return (new AuteurResource($auteur))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Auteur $auteur)
    {
        return new AuteurResource($auteur->load('livres'));
    }

    public function update(FormRequestBiblio $request, Auteur $auteur)
    {
        $auteur->update($request->validated());

        return new AuteurResource($auteur);
    }

    public function destroy(Auteur $auteur)
    {
        $this->service->supprimer($auteur);

        return response()->noContent();
    }
}