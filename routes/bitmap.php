<?php

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Default welcome route
Route::get('/', function () {
    return 'welcome';
});

// BITMAP HOMEPAGE
Route::get('/bitmap', function () {
    $services = Service::all();
    return view('bitmap.home', compact('services'));
})->name('bitmap.home');

// ADMIN DASHBOARD - SHOW SERVICES
Route::get('/admin/services', function () {
    $services = Service::all();
    return view('admin.services', compact('services'));
});

// ADD SERVICE
Route::post('/admin/services', function (Request $request) {
    Service::create([
        'icon' => $request->icon,
        'title' => $request->title,
        'description' => $request->description,
    ]);

    return redirect('/admin/services')->with('success', 'Service added successfully!');
});

// DELETE SERVICE
Route::delete('/admin/services/{service}', function (Service $service) {
    $service->delete();

    return redirect('/admin/services')->with('success', 'Service deleted successfully!');
});

// UPDATE SERVICE
Route::put('/admin/services/{service}', function (Request $request, Service $service) {
    $service->update([
        'title' => $request->title,
        'description' => $request->description,
    ]);

    return redirect('/admin/services')->with('success', 'Service updated successfully!');
});

// DISCOUNT PAGE
Route::get('/discount', function () {
    return view('bitmap.discount');
});

// CONTACT FORM SUBMISSION
Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);

    \Illuminate\Support\Facades\Log::info('Contact Form Submitted:', $request->all());

    return redirect('/bitmap#contact')->with('success', 'Thank you! Your message has been sent successfully.');
});

// ADMIN LOGOUT
Route::post('/admin/logout', function (Request $request) {
    \Illuminate\Support\Facades\Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/bitmap');
})->name('admin.logout');