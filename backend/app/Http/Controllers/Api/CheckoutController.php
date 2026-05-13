<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\SaleResource;
use App\Services\CheckoutService;
use Exception;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function __construct(
        protected CheckoutService $checkoutService
    ) {}

    public function store(CheckoutRequest $request): JsonResponse
    {
        try {
            $sale = $this->checkoutService->processCheckout($request->validated());
            $sale->load(['items', 'user']);
            
            return $this->successResponse(
                new SaleResource($sale), 
                'Transaksi berhasil diproses', 
                201
            );
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }
}
