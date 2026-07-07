<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\AnimalPicture;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnimalShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public static $wrap = '';

    public function toArray(Request $request): array
    {
        $isCritical = $this->whenLoaded('extinctionRisk', fn () => $this->extinctionRisk->name) && $this->extinctionRisk->name === 'Criticamente em Perigo';

        return [
            'name' => [
                'common' => $this->name,
                'scientific' => $this->scientfic_name,
            ],
            'description' => $this->description,
            'measures' => [
                'size' => $this->size,
                'weight' => $this->weight,
            ],
            'feed_class' => $this->whenLoaded('feedClass', fn () => $this->feedClass->name),
            'extinction_risk' => [
                'description' => $this->whenLoaded('extinctionRisk', fn () => $this->extinctionRisk->name),
                'acronym' => $this->whenLoaded('extinctionRisk', fn () => $this->extinctionRisk->acronym),
            ],
            'pictures' => $this->whenLoaded('pictures', $this->pictures->map(fn (AnimalPicture $picture) => url("animals/{$picture->filepath}"))),
            $this->mergeWhen($isCritical, [
                'notice' => 'Este animal está criticamente ameaçado de extinção',
            ]),
        ];
    }
}
