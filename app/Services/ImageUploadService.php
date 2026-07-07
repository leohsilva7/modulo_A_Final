<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Animal;
use Illuminate\Http\UploadedFile;

final readonly class ImageUploadService
{
    public function upload(UploadedFile $image, Animal $animal): string
    {
        $slug = $animal->getSlug();
        $index = $animal->getNextAvailableImageIndex();

        $ext = $image->getClientOriginalExtension();
        $imageName = $index.'.'.$ext;
        $imagePath = $image->storeAs("animals/{$slug}", $imageName, 'public');

        return str_replace('animals/', '', $imagePath);
    }
}
