<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnimalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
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
        ];
    }
}
