<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Service;
use App\Models\Tool;
use App\Models\TeamMember;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProjectController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\TeamController;
use App\Http\Controllers\Admin\SettingController;

// Homepage inayotumia HomeController yako ya mwanzo
Route::get('/', HomeController::class)->name('home');

// Route za Umma (Public Routes)
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/about', AboutController::class)->name('about');
Route::get('/team', TeamController::class)->name('team');
Route::get('/tools', function () {
    $tools = Tool::active()->ordered()->get();
    return view('public.tools.index', compact('tools'));
})->name('tools.index');
Route::view('/careers', 'public.careers.index')->name('careers.index');

// Public Contact Routes (Imewekwa mantiki ya kuhifadhi kwenye database)
Route::get('/contact', fn() => view('public.contact'))->name('contact.create');
Route::post('/contact', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:50',
        'message' => 'required|string',
    ]);

    // Hifadhi kwenye database (Hakikisha unayo Model ya Contact/Message)
    // Kama unatumia jina lingine la Model badilisha hapa, mfano: \App\Models\Message::create($validated);
    \App\Models\ContactMessage::create($validated);

    return back()->with('success', 'Your message has been sent successfully!');
})->name('contact.store');

// Route kuu ya Dashboard
Route::get('/dashboard', function () {
    $summary = [
        'total_projects' => Project::count(),
        'total_services' => Service::count(),
        'total_team_members' => TeamMember::count(),
        'unread_messages' => \App\Models\ContactMessage::count(),
    ];

    $statusBreakdown = [
        'completed' => Project::where('status', 'completed')->count(),
        'ongoing' => Project::where('status', 'ongoing')->count(),
        'planned' => Project::where('status', 'planned')->count(),
    ];

    $recentMessages = \App\Models\ContactMessage::latest()->take(5)->get(); 
    $recentProjects = Project::latest()->take(5)->get();

    return view('admin.dashboard', compact('summary', 'statusBreakdown', 'recentMessages', 'recentProjects'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // Admin Dashboard
    Route::get('/admin/dashboard', function () {
        $summary = [
            'total_projects' => Project::count(),
            'total_services' => Service::count(),
            'total_team_members' => TeamMember::count(),
            'unread_messages' => \App\Models\ContactMessage::count(),
        ];

        $statusBreakdown = [
            'completed' => Project::where('status', 'completed')->count(),
            'ongoing' => Project::where('status', 'ongoing')->count(),
            'planned' => Project::where('status', 'planned')->count(),
        ];

        $recentMessages = \App\Models\ContactMessage::latest()->take(5)->get(); 
        $recentProjects = Project::latest()->take(5)->get();

        return view('admin.dashboard', compact('summary', 'statusBreakdown', 'recentMessages', 'recentProjects'));
    })->name('admin.dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // --- ADMIN MODULES ROUTES ---
    
   // Projects Management (Zilizokamilika)
    Route::get('/admin/projects', function () {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    })->name('admin.projects.index');
    
    Route::get('/admin/projects/create', fn() => view('admin.projects.create'))->name('admin.projects.create');

    Route::post('/admin/projects', function (Request $request) {
        $validated = $request->validate([
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'title.*' => 'nullable|string|max:255',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string',
            'client' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'status' => 'required|string',
            'cover_image' => 'nullable|image|max:2048',
            'cover' => 'nullable|image|max:2048',
        ]);

        $primaryTitle = $request->input('title.en')
            ?? $request->input('title.' . config('translatable.fallback_locale', 'en'))
            ?? (is_array($validated['title'] ?? null) ? reset($validated['title']) : null);

        $validated['slug'] = $primaryTitle ? \Illuminate\Support\Str::slug((string) $primaryTitle) : \Illuminate\Support\Str::slug('project');

        $coverFile = $request->file('cover_image') ?: $request->file('cover');
        if ($coverFile) {
            $validated['cover_image'] = $coverFile->store('projects', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured');

        Project::create($validated);
        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    })->name('admin.projects.store');

    Route::get('/admin/projects/{project}/edit', function (Project $project) {
        return view('admin.projects.edit', compact('project'));
    })->name('admin.projects.edit');

    Route::put('/admin/projects/{project}', function (Request $request, Project $project) {
        $validated = $request->validate([
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'title.*' => 'nullable|string|max:255',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string',
            'client' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'status' => 'required|string',
            'cover_image' => 'nullable|image|max:2048',
            'cover' => 'nullable|image|max:2048',
        ]);

        $primaryTitle = $request->input('title.en')
            ?? $request->input('title.' . config('translatable.fallback_locale', 'en'))
            ?? (is_array($validated['title'] ?? null) ? reset($validated['title']) : null);

        if ($primaryTitle) {
            $validated['slug'] = \Illuminate\Support\Str::slug((string) $primaryTitle);
        }

        $coverFile = $request->file('cover_image') ?: $request->file('cover');
        if ($coverFile) {
            $validated['cover_image'] = $coverFile->store('projects', 'public');
        } else {
            unset($validated['cover_image']);
        }

        $validated['is_featured'] = $request->has('is_featured');

        $project->update($validated);
        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    })->name('admin.projects.update');

    Route::delete('/admin/projects/{project}', function (Project $project) {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    })->name('admin.projects.destroy');

    // Services Management
    Route::get('/admin/services', function () {
        $services = Service::latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    })->name('admin.services.index');

    Route::get('/admin/services/create', fn() => view('admin.services.create'))->name('admin.services.create');

    Route::post('/admin/services', function (Request $request) {
        $validated = $request->validate([
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'summary' => 'nullable|array',
            'description' => 'nullable|array',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        // Auto-generate slug from English title
        $validated['slug'] = \Illuminate\Support\Str::slug($request->input('title.en'));

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('services', 'public');
        }

        // Handle is_active checkbox
        $validated['is_active'] = $request->has('is_active');

        // Ensure summary has a value (required json column)
        if (empty($validated['summary'])) {
            $validated['summary'] = $validated['title'];
        }

        Service::create($validated);
        return redirect()->route('admin.services.index')->with('success', 'Service created successfully!');
    })->name('admin.services.store');

    Route::get('/admin/services/{service}/edit', function (Service $service) {
        return view('admin.services.edit', compact('service'));
    })->name('admin.services.edit');
    Route::delete('/admin/services/{service}', function (Service $service) {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    })->name('admin.services.destroy');

    Route::put('/admin/services/{service}', function (Request $request, Service $service) {
        $validated = $request->validate([
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'summary' => 'nullable|array',
            'description' => 'nullable|array',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        // Update slug from English title
        $validated['slug'] = \Illuminate\Support\Str::slug($request->input('title.en'));

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('services', 'public');
        } else {
            unset($validated['image']);
        }

        // Handle is_active checkbox
        $validated['is_active'] = $request->has('is_active');

        // Ensure summary has a value (required json column)
        if (empty($validated['summary'])) {
            $validated['summary'] = $validated['title'];
        }

        $service->update($validated);
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    })->name('admin.services.update');

    // Team Management
    Route::get('/admin/team', function () {
        $members = TeamMember::latest()->paginate(10);
        return view('admin.team.index', compact('members'));
    })->name('admin.team.index');

    Route::get('/admin/team/create', fn() => view('admin.team.create'))->name('admin.team.create');

    Route::post('/admin/team', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|array',
            'role.en' => 'required|string|max:255',
            'bio' => 'nullable|array',
            'linkedin_url' => 'nullable|url',
            'order' => 'nullable|integer',
            'photo' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('team', 'public');
        }
        
        $validated['is_active'] = $request->has('is_active');

        TeamMember::create($validated);
        return redirect()->route('admin.team.index')->with('success', 'Team member added successfully!');
    })->name('admin.team.store');

    Route::get('/admin/team/{teamMember}/edit', function (TeamMember $teamMember) {
        return view('admin.team.edit', compact('teamMember'));
    })->name('admin.team.edit');

    Route::put('/admin/team/{teamMember}', function (Request $request, TeamMember $teamMember) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|array',
            'role.en' => 'required|string|max:255',
            'bio' => 'nullable|array',
            'linkedin_url' => 'nullable|url',
            'order' => 'nullable|integer',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('team', 'public');
        } else {
            unset($validated['photo']);
        }

        $validated['is_active'] = $request->has('is_active');

        $teamMember->update($validated);
        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully!');
    })->name('admin.team.update');

    Route::delete('/admin/team/{teamMember}', function (TeamMember $teamMember) {
        $teamMember->delete();
        return redirect()->route('admin.team.index')->with('success', 'Team member deleted successfully!');
    })->name('admin.team.destroy');

    // Testimonials Management
    Route::get('/admin/testimonials', function () {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    })->name('admin.testimonials.index');

    Route::get('/admin/testimonials/create', fn() => view('admin.testimonials.create'))->name('admin.testimonials.create');

    Route::post('/admin/testimonials', function (Request $request) {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'message' => 'required|array',
            'message.en' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'client_photo' => 'nullable|image|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('client_photo')) {
            $validated['client_photo'] = $request->file('client_photo')->store('testimonials', 'public');
        }

        // Handle is_active checkbox
        $validated['is_active'] = $request->has('is_active');

        Testimonial::create($validated);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully!');
    })->name('admin.testimonials.store');

    Route::get('/admin/testimonials/{testimonial}/edit', function (Testimonial $testimonial) {
        return view('admin.testimonials.edit', compact('testimonial'));
    })->name('admin.testimonials.edit');

    Route::put('/admin/testimonials/{testimonial}', function (Request $request, Testimonial $testimonial) {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'message' => 'required|array',
            'message.en' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'client_photo' => 'nullable|image|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('client_photo')) {
            $validated['client_photo'] = $request->file('client_photo')->store('testimonials', 'public');
        } else {
            unset($validated['client_photo']);
        }

        // Handle is_active checkbox
        $validated['is_active'] = $request->has('is_active');

        $testimonial->update($validated);
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully!');
    })->name('admin.testimonials.update');

    Route::delete('/admin/testimonials/{testimonial}', function (Testimonial $testimonial) {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully!');
    })->name('admin.testimonials.destroy');

    // Messages Management (Imeunganishwa na Database)
    Route::get('/admin/messages', function () {
        $messages = \App\Models\ContactMessage::latest()->paginate(10);
        return view('admin.messages.index', compact('messages'));
    })->name('admin.messages.index');

    Route::get('/admin/messages/{id}', function ($id) {
        $message = \App\Models\ContactMessage::findOrFail($id);
        return view('admin.messages.show', compact('message'));
    })->name('admin.messages.show');

    Route::delete('/admin/messages/{id}', function ($id) {
        \App\Models\ContactMessage::findOrFail($id)->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted successfully!');
    })->name('admin.messages.destroy');

    // Gallery Management
    Route::get('/admin/gallery', function () {
        $items = GalleryItem::latest()->paginate(10);
        return view('admin.gallery.index', compact('items'));
    })->name('admin.gallery.index');

    Route::get('/admin/gallery/create', fn() => view('admin.gallery.create'))->name('admin.gallery.create');

    Route::post('/admin/gallery', function (Request $request) {
        $validated = $request->validate([
            'title' => 'nullable|array',
            'category' => 'nullable|string',
            'image' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gallery', 'public');
        }

        GalleryItem::create($validated);
        return redirect()->route('admin.gallery.index')->with('success', 'Image added successfully!');
    })->name('admin.gallery.store');

    Route::get('/admin/gallery/{galleryItem}/edit', function (GalleryItem $galleryItem) {
        return view('admin.gallery.edit', compact('galleryItem'));
    })->name('admin.gallery.edit');

    Route::put('/admin/gallery/{galleryItem}', function (Request $request, GalleryItem $galleryItem) {
        $validated = $request->validate([
            'title' => 'nullable|array',
            'category' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gallery', 'public');
        } else {
            unset($validated['image']);
        }

        $galleryItem->update($validated);
        return redirect()->route('admin.gallery.index')->with('success', 'Image updated successfully!');
    })->name('admin.gallery.update');

    Route::delete('/admin/gallery/{galleryItem}', function (GalleryItem $galleryItem) {
        $galleryItem->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Image deleted successfully!');
    })->name('admin.gallery.destroy');

    // Settings Management
    Route::get('/admin/settings', [SettingController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    // Content Pages Management
    Route::get('/admin/about', [SettingController::class, 'editAbout'])->name('admin.about.edit');
    Route::put('/admin/about', [SettingController::class, 'updateAbout'])->name('admin.about.update');

    Route::get('/admin/careers', [SettingController::class, 'editCareers'])->name('admin.careers.edit');
    Route::put('/admin/careers', [SettingController::class, 'updateCareers'])->name('admin.careers.update');

    Route::get('/admin/tools', function () {
        $tools = Tool::latest()->paginate(10);
        return view('admin.tools.index', compact('tools'));
    })->name('admin.tools.index');
    Route::get('/admin/tools/create', fn() => view('admin.tools.create'))->name('admin.tools.create');

    Route::post('/admin/tools', function (Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('tools', 'public');
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        Tool::create($validated);

        return redirect()->route('admin.tools.index')->with('success', 'Tool added successfully!');
    })->name('admin.tools.store');

    Route::get('/admin/tools/{tool}/edit', function (Tool $tool) {
        return view('admin.tools.edit', compact('tool'));
    })->name('admin.tools.edit');

    Route::put('/admin/tools/{tool}', function (Request $request, Tool $tool) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('tools', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $tool->update($validated);

        return redirect()->route('admin.tools.index')->with('success', 'Tool updated successfully!');
    })->name('admin.tools.update');

    Route::delete('/admin/tools/{tool}', function (Tool $tool) {
        $tool->delete();
        return redirect()->route('admin.tools.index')->with('success', 'Tool deleted successfully!');
    })->name('admin.tools.destroy');
});

require __DIR__.'/auth.php';