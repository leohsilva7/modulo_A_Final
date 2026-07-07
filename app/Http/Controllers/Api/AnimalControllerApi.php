<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\QueryRequest;
use App\Http\Resources\AnimalResource;
use App\Http\Resources\AnimalShowResource;
use App\Models\Animal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

final class AnimalControllerApi extends Controller
{
    public function index(QueryRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $animals = Animal::query()
            ->with(['feedClass', 'extinctionRisk'])
            ->where('status_id', '!=', 2)
            ->when($validated['max_size'] ?? null,
                fn (Builder $query, $maxSize) => $query->where('size', '<=', $maxSize)
            )
            ->when($validated['min_size'] ?? null,
                fn (Builder $query, $minSize) => $query->where('size', '>=', $minSize)
            )
            ->when($validated['max_weight'] ?? null,
                fn (Builder $query, $maxWeight) => $query->where('weight', '<=', $maxWeight)
            )
            ->when($validated['min_weight'] ?? null,
                fn (Builder $query, $minWeight) => $query->where('weight', '>=', $minWeight)
            )
            ->when($validated['category_id'] ?? null,
                fn (Builder $query, $categoryId) => $query->where('category_id', $categoryId)
            )
            ->when($validated['risk'] ?? null,
                fn (Builder $query, $risk) => $query->whereRelation('extinctionRisk', 'acronym', $risk)
            )
            ->orderBy('visits', $validated['sort_by'] ?? 'asc')
            ->paginate(10);

        return response()->json([
            'data' => AnimalResource::collection($animals->items()),
            'pagination' => [
                'current_page' => $animals->currentPage(),
                'total_pages' => $animals->lastPage(),
                'per_page' => $animals->perPage(),
                'next_page_url' => $animals->nextPageUrl(),
                'prev_page_url' => $animals->previousPageUrl(),
            ],
        ]);
    }

    public function show(Animal $animal): AnimalShowResource
    {
        $animal->load('pictures');
        $animal->incrementVisit();

        return new AnimalShowResource($animal);
    }
}
