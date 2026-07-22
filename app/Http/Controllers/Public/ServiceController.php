<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::active()->ordered()->get();

        return view('public.services.index', compact('services'));
    }

    public function show(Service $service)
{
    // Tafuta huduma zingine ambazo sio hii ya sasa ili ziwe related
    $related = Service::where('id', '!=', $service->id)
                      ->where('is_active', true)
                      ->take(3)
                      ->get();

    return view('public.services.show', compact('service', 'related'));
}
}
