<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $services = Service::active()->ordered()->take(6)->get();
        $featuredProjects = Project::featured()->latest()->take(6)->get();
        $testimonials = Testimonial::active()->latest()->take(8)->get();

        $stats = [
            'projects_completed' => Project::where('status', 'completed')->count(),
            'years_experience' => now()->year - 2010, // adjust to company founding year
            'clients_served' => Project::whereNotNull('client')->distinct('client')->count('client'),
            'ongoing_projects' => Project::where('status', 'ongoing')->count(),
        ];

        return view('public.home', compact('services', 'featuredProjects', 'testimonials', 'stats'));
    }
}
