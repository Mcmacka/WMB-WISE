<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageOptimizationService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Resize + compress an uploaded image and store it on the public disk.
     * Returns the relative storage path (e.g. "projects/abc123.jpg").
     */
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1600, int $quality = 80): string
    {
        $filename = Str::uuid() . '.' . 'webp';
        $path = trim($directory, '/') . '/' . $filename;

        $image = $this->manager->read($file->getRealPath());

        if ($image->width() > $maxWidth) {
            $image->scaleDown(width: $maxWidth);
        }

        $encoded = $image->toWebp($quality);

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
