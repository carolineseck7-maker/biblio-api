<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormRequestBiblio;
use App\Http\Resources\MembreResource;
use App\Models\Membre;
use App\Services\MembreService;

class MembreController extends Controller
{
    public function __construct(private MembreService $service) {}

    public function index()
    {
        return MembreResource::collection(Membre::paginate(15));
    }

    public function store(FormRequestBiblio $request)
    {
        $membre = Membre::create($request->validated());

        return (new MembreResource($membre))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Membre $membre)
    {
        return new MembreResource($membre->load('emprunts'));
    }

    public function update(FormRequestBiblio $request, Membre $membre)
    {
        $membre->update($request->validated());

        return new MembreResource($membre);
    }

    public function destroy(Membre $membre)
    {
        $this->service->supprimer($membre);

        return response()->noContent();
    }
}