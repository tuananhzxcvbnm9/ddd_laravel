<?php

declare(strict_types=1);

namespace App\Interfaces\Http\Controllers;

use App\Application\Catalog\DTOs\CreateProductInput;
use App\Application\Catalog\UseCases\CreateProductUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ProductController
{
    public function store(Request $request, CreateProductUseCase $useCase): JsonResponse
    {
        $payload = $request->validate([
            'id' => ['required', 'string'],
            'name' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $useCase->execute(new CreateProductInput(
            $payload['id'],
            $payload['name'],
            $payload['price'],
        ));

        return response()->json(['message' => 'Product created'], 201);
    }
}
