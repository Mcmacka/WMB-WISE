<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class ImageOptimizationService
{
    protected ?ImageManager $manager = null;
    protected bool $canOptimize = false;

    public function __construct()
    {
        if (extension_loaded('gd')) {
            $this->manager = new ImageManager(['driver' => 'gd']);
            $this->canOptimize = true;
        } elseif (extension_loaded('imagick')) {
            $this->manager = new ImageManager(['driver' => 'imagick']);
            $this->canOptimize = true;
        }
    }

    /**
     * Resize + compress an uploaded image and store it on the public disk.
     * Returns the relative storage path (e.g. "projects/abc123.jpg").
     */
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1600, int $quality = 80): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::uuid() . '.' . ($this->canOptimize ? 'webp' : $extension);
        $path = trim($directory, '/') . '/' . $filename;

        if ($this->canOptimize && $this->manager) {
            $image = $this->manager->make($file->getRealPath());

            if ($image->width() > $maxWidth) {
                $image->resize($maxWidth, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            $encoded = $image->encode('webp', $quality);
            Storage::disk('public')->put($path, (string) $encoded);
        } else {
            Storage::disk('public')->putFileAs($directory, $file, $filename);
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
