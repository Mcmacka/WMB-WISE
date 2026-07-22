<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestimonialRequest;
use App\Models\Testimonial;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(protected ImageOptimizationService $images)
    {
    }

    public function index(): View
    {
        $testimonials = Testimonial::latest()->paginate(15);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.create');
    }

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('client_photo');

        if ($request->hasFile('client_photo')) {
            $data['client_photo'] = $this->images->store($request->file('client_photo'), 'testimonials', maxWidth: 400);
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(StoreTestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->safe()->except('client_photo');

        if ($request->hasFile('client_photo')) {
            $this->images->delete($testimonial->client_photo);
            $data['client_photo'] = $this->images->store($request->file('client_photo'), 'testimonials', maxWidth: 400);
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->images->delete($testimonial->client_photo);
        $testimonial->delete();

        return back()->with('success', 'Testimonial removed.');
    }
}
