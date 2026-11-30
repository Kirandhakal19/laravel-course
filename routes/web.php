<?php

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Default welcome route
Route::get('/', function () {
    return 'welcome';
});

// Your untouched grocery route
Route::get('/grocery', function () {
    return view('grocery');
}); 


// This fetches the services from the database and passes them to the view
Route::get('/bitmap', function () {
    $services = Service::all(); 
    return view('bitmap.home', compact('services')); 
})->name('bitmap.home');


// --- ADMIN DASHBOARD ---
// 1. Show the form AND the list of services
Route::get('/admin/services', function () {
    $services = Service::all(); // Fetch services
    return view('admin.services', compact('services')); // Pass to view
});

// 2. Save the new service to the database
Route::post('/admin/services', function (Request $request) {
    Service::create([
        'icon' => $request->icon,
        'title' => $request->title,
        'description' => $request->description,
    ]);
    return redirect('/admin/services')->with('success', 'Service added successfully!');
});
// 3. Delete an existing service
Route::delete('/admin/services/{service}', function (App\Models\Service $service) {
    $service->delete();
    return redirect('/admin/services')->with('success', 'Service deleted successfully!');
});

// 4. Update an existing service (Edit)
Route::put('/admin/services/{service}', function (Illuminate\Http\Request $request, App\Models\Service $service) {
    $service->update([
        'title' => $request->title,
        'description' => $request->description,
    ]);
    return redirect('/admin/services')->with('success', 'Service updated successfully!');
});

// --- DISCOUNT PAGE ---
Route::get('/discount', function () {
    return view('bitmap.discount');
});
// --- CONTACT FORM SUBMISSION ---
Route::post('/contact', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);

    \Illuminate\Support\Facades\Log::info('Contact Form Submitted:', $request->all());

    return redirect('/bitmap#contact')->with('success', 'Thank you! Your message has been sent successfully.');
});