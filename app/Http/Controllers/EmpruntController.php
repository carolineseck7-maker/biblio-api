<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormRequestBiblio;
use App\Http\Resources\EmpruntResource;
use App\Models\Emprunt;
use App\Services\EmpruntService;

class EmpruntController extends Controller
{
    public function __construct(private EmpruntService $service) {}

    public function index()
    {
        return EmpruntResource::collection(
            Emprunt::with(['livre', 'membre'])->paginate(15)
        );
    }

    public function store(FormRequestBiblio $request)
    {
        $emprunt = $this->service->emprunter($request->validated());

        return (new EmpruntResource($emprunt->load(['livre', 'membre'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Emprunt $emprunt)
    {
        return new EmpruntResource($emprunt->load(['livre', 'membre']));
    }

    public function retour(Emprunt $emprunt)
    {
        $emprunt = $this->service->retourner($emprunt);

        return new EmpruntResource($emprunt->load(['livre', 'membre']));
    }
}