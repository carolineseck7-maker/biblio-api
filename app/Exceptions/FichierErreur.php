<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class FichierErreur extends Exception
{
    public function __construct(
        string $message,
        private int $statusCode = 409
    ) {
        parent::__construct($message);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], $this->statusCode);
    }
}
