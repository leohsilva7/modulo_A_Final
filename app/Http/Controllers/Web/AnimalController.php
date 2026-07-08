<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnimalRequest;
use App\Http\Requests\AnimalUpdateRequest;
use App\Models\Animal;
use App\Models\Category;
use App\Models\ExtinctionRisk;
use App\Models\FeedClass;
use App\Models\Status;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AnimalController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'filter' => ['nullable', 'string'],
            'category' => ['nullable', 'string'],
            'risk' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ]);
        $categories = Category::query()->select('id', 'name')->get();
        $risks = ExtinctionRisk::query()->select('id', 'name')->get();
        $status = Status::query()->select('id', 'name')->get();

        $animals = Animal::query()
            ->with(['extinctionRisk', 'pictures', 'status', 'category', 'feedClass'])
            ->when(empty($validated['filter']),
                fn(Builder $query) => $query->orderBy('status_id')->orderBy('name')
            )
            ->when(($validated['filter'] ?? null),
                fn(Builder $query) => $query->where('name', 'like', "%{$validated['filter']}%")->orWhere('scientific_name', 'like', "%{$validated['filter']}%")
            )
            ->when(($validated['category'] ?? null),
                fn(Builder $query) => $query->where('category_id', "{$validated['category']}")
            )
            ->when(($validated['risk'] ?? null),
                fn(Builder $query) => $query->where('extinction_risk_id', "{$validated['risk']}")
            )
            ->when(($validated['status'] ?? null),
                fn(Builder $query) => $query->where('status_id', "{$validated['status']}")
            )
            ->get();

        return \view('animals.list', compact('categories', 'risks', 'status', 'animals'));
    }

    public function increment(Animal $animal): JsonResponse
    {
        $animal->incrementVisit();

        return response()->json([
            'visits' => $animal->visits,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::query()->select('id', 'name')->get();
        $risks = ExtinctionRisk::query()->select('id', 'name')->get();
        $status = Status::query()->select('id', 'name')->get();
        $feedClasses = FeedClass::query()->select('id', 'name')->get();

        return \view('animals.create', compact('categories', 'risks', 'status', 'feedClasses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AnimalRequest $request): RedirectResponse
    {
        $newAnimal = Animal::query()->create($request->safe()->except('images'));
        $slug = $newAnimal->getSlug();
        $imageIndex = $newAnimal->getNextAvailableImageIndex();

        foreach ($request->file('images') as $image) {
            $imagePath = $this->imageUploadService->upload($image, $slug, $imageIndex);
            $newAnimal->pictures()->create([
                'filepath' => $imagePath,
            ]);
            $imageIndex++;
        }

        return to_route('animal.index')->with([
            'message' => 'Animal criado com sucesso',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Animal $animal): View
    {
        $status = Status::query()->select('id', 'name')->get();

        return \view('animals.edit', compact('animal', 'status'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AnimalUpdateRequest $request, Animal $animal): RedirectResponse
    {
        if ($request->has('remove_images')) {
            $picturesToRemove = $animal->pictures()->whereIn('id', $request->input('remove_images'))->get();
            foreach ($picturesToRemove as $picture) {
                Storage::disk('public')->delete("animals/{$picture->filepath}");
                $picture->delete();
            }
        }
        $animal->refresh();
        if ($request->has('images')) {
            $slug = $animal->getSlug();
            $imageIndex = $animal->getNextAvailableImageIndex();
            foreach ($request->file('images') as $image) {
                $imagePath = $this->imageUploadService->upload($image, $slug, $imageIndex);
                $animal->pictures()->create([
                    'filepath' => $imagePath,
                ]);
                $imageIndex++;
            }
        }
        $animal->update($request->safe()->except('images', 'remove_images'));

        return to_route('animal.index')->with([
            'message' => 'Animal atualizado com sucesso',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @throws Throwable
     */
    public function destroy(Animal $animal): RedirectResponse
    {
        $slug = $animal->getSlug();
        DB::transaction(function () use ($animal) {
            try {
                Schema::disableForeignKeyConstraints();
                DB::table('excluded_animals')->insert([
                    'animal_id' => $animal->id,
                ]);
                $animal->delete();
            } finally {
                Schema::enableForeignKeyConstraints();
            }
        });
        if (Storage::disk('public')->exists("animals/{$slug}")) {
            Storage::disk('public')->move("animals/{$slug}", "animals/excluded_animals/{$slug}");
        }

        return to_route('animal.index')->with([
            'message' => 'Animal deletado com sucesso',
        ]);
    }
}
