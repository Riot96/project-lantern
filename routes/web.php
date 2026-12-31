<?php

use App\Models\Event;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $pages = ['home' => 'Home', 'about' => 'About Us', 'resources' => 'Resources', 'contact' => 'Contact Us'];
    $page = $request->query('page', 'home');
    abort_unless(is_string($page) && isset($pages[$page]), 404);

    $upcomingEvents = collect();
    $pastEvents = collect();
    $resources = collect();

    if ($page === 'home') {
        $upcomingEvents = Event::where('published', true)->where('ends_at', '>=', now())
            ->orderBy('starts_at')->get();
        $pastEvents = Event::where('published', true)->where('ends_at', '<', now())
            ->orderByDesc('starts_at')->get();
    } elseif ($page === 'resources') {
        $resources = Resource::orderBy('name')->get();
    }

    return view('preview', compact('pages', 'page', 'upcomingEvents', 'pastEvents', 'resources'));
});

Route::get('/events/{event:slug}', function (Event $event) {
    abort_unless($event->published, 404);
    return view('event', compact('event'));
})->name('events.show');
