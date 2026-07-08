<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;

final readonly class ImageUploadService
{
    public function upload(UploadedFile $image, string $slug, int $index): string
    {
        $ext = $image->getClientOriginalExtension();
        $imageName = $index . '.' . $ext;
        $imagePath = $image->storeAs("animals/{$slug}", $imageName, 'public');

        return str_replace('animals/', '', $imagePath);
    }
}
