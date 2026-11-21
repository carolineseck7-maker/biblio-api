<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormRequestBiblio;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use App\Services\LivreService;

class LivreController extends Controller
{
    public function __construct(private LivreService $service) {}

    public function index()
    {
        return LivreResource::collection(
            Livre::with('auteur')->paginate(15)
        );
    }

    public function store(FormRequestBiblio $request)
    {
        $livre = Livre::create($request->validated());

        return (new LivreResource($livre->load('auteur')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Livre $livre)
    {
        return new LivreResource($livre->load('auteur'));
    }

    public function update(FormRequestBiblio $request, Livre $livre) { $livre->update($request->validated()); $livre->mettreAJourDisponibilite(); return new LivreResource($livre->load('auteur')); }
    public function destroy(Livre $livre)
    {
        $this->service->supprimer($livre);

        return response()->noContent();
    }
}