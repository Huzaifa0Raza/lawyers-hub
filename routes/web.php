<?php
Namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\clientController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LawyerDashboardController;





Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'submit'])
     ->name('contact.submit');



    //  GET: Home page  //
Route::get('/home', function () {
    return view('/home');
})->name('home');



    //  Register Route  //
Route::get('/register',[AuthController::class,'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showloginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');



    //  Booking Route  //
//  Book Now - GET (Form dikhane ke liye)  //
Route::get('/book-now', function () {
    return view('book-now');
})->name('book.now')->middleware('auth'); // <-- Only logged in users can view //



    //  Book Now - POST (Form submit karke DB me save karne ke liye)  //
Route::post('/book-now', [BookingController::class, 'submit'])
    ->name('book.now.submit')
    ->middleware('auth'); // <-- Only logged in users can submit //



    //  Lawyer Search Route  //
Route::get('/find-lawyer', [LawyerSearchController::class, 'index'])->name('find.lawyer');
// Route::get('/lawyer/profile/{id}', [YourProfileController::class, 'show'])->name('lawyers.profile');



    //  Add Lawyer Route  //
Route::get('/add-lawyer', function () {
    return view('add-lawyer');  
});



    //  About Us Route  //
Route::get('/about', function () {
    return view('about');  
});



    //  Add Client Route  //
Route::view('/add-client', 'add-client')->name('add-client');



    //  Lawyers Route  //
Route::view('/lawyers', 'lawyers')->name('lawyers');



// Lawyers Profile Pages
Route::get('/lawyers/zain', function () {
    return view('lawyers.zain-ahmed');
})->name('lawyer.zain');

Route::get('/lawyers/hassan', function () {
    return view('lawyers.hassan-raza');
})->name('lawyer.hassan');

Route::get('/lawyers/ali', function () {
    return view('lawyers.ali-farooq');
})->name('lawyer.ali');

Route::get('/lawyers/usman', function () {
    return view('lawyers.usman-tariq');
})->name('lawyer.usman');

Route::get('/lawyers/farhan', function () {
    return view('lawyers.farhan-qureshi');
})->name('lawyer.farhan');

Route::get('/lawyers/salman', function () {
    return view('lawyers.salman-malik');
})->name('lawyer.salman');

Route::get('/lawyers/danish', function () {
    return view('lawyers.danish-khan');
})->name('lawyer.danish');

Route::get('/lawyers/imran', function () {
    return view('lawyers.imran-shah');
})->name('lawyer.imran');

Route::get('/lawyers/taha', function () {
    return view('lawyers.taha-khalid');
})->name('lawyer.taha');


    //  Create Profile Route  //
Route::view('/create-profile', 'create-profile')->name('create-profile');



    //  Searching Route  //
Route::get('/lawyer/search', [LawyerSearchController::class, 'search'])->name('lawyer.search');
Route::get('/lawyers/profile', [LawyerProfileController::class, 'show'])->name('lawyer.profile');



    //  Logout Route  //
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



    //  Book Now Route  //
Route::post('/book-now', [AppointmentController::class, 'store'])->name('book.now.submit');



    //  Laws Routes  //
Route::view('/practice-areas/family-law', 'family-law')->name('family.law');
Route::view('/practice-areas/criminal-defense', 'criminal-defense')->name('criminal.defense');
Route::view('/practice-areas/corporate-law', 'corporate-law')->name('corporate.law');



    //  Dashboards Protected by Auth  //
Route::middleware(['auth'])->group(function () {



    // ✅ Client Dashboard  //
    Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
    Route::get('/client/profile', fn () => view('client.profile'))->name('client.profile');



    // ✅ Lawyer Dashboard  //
    Route::get('/lawyer/dashboard', [LawyerController::class, 'index'])->name('lawyer.dashboards');
});



    //  Logout  //
Route::post('/logout',[DashboardController::class, 'logout'])->name('logout');



    //  Feedback Route  //
Route::get('feedback', function() {
    return view('layouts.app');
});



    //  Inner Dashboard Routes  //  
Route::prefix('client')->group(function () {
    Route::get('/profile', [clientController::class, 'profile'])->name('client.profile');
    Route::get('/appointments', [clientController::class, 'appointments'])->name('client.appointments');
    Route::get('/inquiries', [clientController::class, 'inquiries'])->name('client.inquiries');
    Route::get('/cause-list', [clientController::class, 'causeList'])->name('client.cause-list');
    Route::get('/documents', [clientController::class, 'documents'])->name('client.documents');
    Route::get('/change-password', [clientController::class, 'changePassword'])->name('client.change-password');//

});



    //  Lawyer Dashboard Route  //
Route::middleware(['auth', 'isLawyer'])->group(function () {
    Route::get('/lawyer-dashboard', [LawyerDashboardController::class, 'index'])->name('lawyer.dashboard');
});

