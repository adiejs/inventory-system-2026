<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockMutationRequest;
use App\Http\Resources\StockMutationResource;
use App\Services\StockMutationService;
use Exception;
use Illuminate\Http\JsonResponse;

class StockMutationController extends Controller
{
    public function __construct(
        protected StockMutationService $stockMutationService
    ) {}

    public function store(StockMutationRequest $request): JsonResponse
    {
        try {
            $mutation = $this->stockMutationService->mutate($request->validated());
            $mutation->load(['product', 'user']); // Load relasi untuk respon
            
            return $this->successResponse(
                new StockMutationResource($mutation), 
                'Mutasi stok berhasil diproses', 
                201
            );
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}
