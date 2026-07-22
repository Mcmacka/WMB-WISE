<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryItemRequest;
use App\Models\GalleryItem;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(protected ImageOptimizationService $images)
    {
    }

    public function index(): View
    {
        $items = GalleryItem::ordered()->paginate(24);

        return view('admin.gallery.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(StoreGalleryItemRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image'] = $this->images->store($request->file('image'), 'gallery');

        GalleryItem::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Image added to gallery.');
    }

    public function edit(GalleryItem $galleryItem): View
    {
        return view('admin.gallery.edit', ['item' => $galleryItem]);
    }

    public function update(StoreGalleryItemRequest $request, GalleryItem $galleryItem): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $this->images->delete($galleryItem->image);
            $data['image'] = $this->images->store($request->file('image'), 'gallery');
        }

        $galleryItem->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        $this->images->delete($galleryItem->image);
        $galleryItem->delete();

        return back()->with('success', 'Gallery item deleted.');
    }
}
