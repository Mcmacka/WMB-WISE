<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __invoke(): View
    {
        $items = GalleryItem::ordered()->get()->groupBy('category');

        return view('public.gallery.index', compact('items'));
    }
}
