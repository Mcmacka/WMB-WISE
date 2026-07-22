<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Support\Str;

class ProjectService
{
    public function __construct(protected ImageOptimizationService $images)
    {
    }

    public function create(array $data, ?\Illuminate\Http\UploadedFile $cover = null, array $gallery = []): Project
    {
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']['en'] ?? Str::random(8));

        if ($cover) {
            $data['cover_image'] = $this->images->store($cover, 'projects/covers');
        }

        $project = Project::create($data);

        $this->attachGalleryImages($project, $gallery);

        return $project;
    }

    public function update(Project $project, array $data, ?\Illuminate\Http\UploadedFile $cover = null, array $gallery = []): Project
    {
        if ($cover) {
            $this->images->delete($project->cover_image);
            $data['cover_image'] = $this->images->store($cover, 'projects/covers');
        }

        $project->update($data);

        $this->attachGalleryImages($project, $gallery);

        return $project;
    }

    public function delete(Project $project): void
    {
        $this->images->delete($project->cover_image);

        foreach ($project->images as $image) {
            $this->images->delete($image->path);
        }

        $project->delete();
    }

    protected function attachGalleryImages(Project $project, array $files): void
    {
        foreach ($files as $index => $file) {
            $path = $this->images->store($file, 'projects/gallery');

            ProjectImage::create([
                'project_id' => $project->id,
                'path' => $path,
                'order' => $project->images()->count() + $index,
            ]);
        }
    }
}
