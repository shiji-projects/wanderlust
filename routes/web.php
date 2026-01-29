<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

    // Static pages
    // Route::view('/', 'index');
    Route::view('about', 'about');
    Route::view('services', 'services');                                             //No controller is needed.
    Route::view('contact', 'contact');

    // Authentication
    // Public (guest) routes – No middleware , Public routes (no middleware protection): Login page, login form processing.
    Route::get('login', [LoginController::class, 'login']);// Used when you fetch data or show a page or showing a list or a form in browser.
    Route::post('login-user', [LoginController::class, 'loginUser'])->name('login-user');


    // Protect everything else (after login)
    Route::group(['middleware' => ['web', 'prevent-back-history', 'auth.custom']], function () {
    Route::get('dashboard', [LoginController::class, 'dashboard']);
    Route::get('logout', [LoginController::class, 'logout']);

    // Contact form
    Route::post('contact', [ContactController::class, 'adddata']);  // this is for contact form submission
    Route::post('/', [ContactController::class, 'adddata']);       // this is  // this will overlap with homepage `/`
    Route::get('contact_lists', [ContactController::class, 'listnew']);
    Route::get('delete/{id}',[ContactController::class,'delete']); 
    //  renamed route to avoid clash with package delete

    // Packages
    Route::view('add_package', 'packages_manage');                                              // Show form admin can add packages
    Route::post('package', [PackageController::class, 'addPackage'])->name('addPackage');      // admin Create package
    Route::get('packageslist', [PackageController::class, 'index'])->name('packages');        // for adminside viewing packages
    Route::get('pkg',[PackageController::class,'packageuserlist'])->name('pkg');             // for  userside viewing packages
    Route::get('package/edit/{id}', [PackageController::class, 'showdata'])->name('packages.edit');
    Route::put('package/edit/{id}', [PackageController::class, 'update'])->name('packages.update');
    Route::get('delete-package/{id}', [PackageController::class, 'delete'])->name('packages.delete');
    //  renamed to delete-package (otherwise clashes with contact delete)

    Route::get('package/{id}', [PackageController::class, 'show'])->name('package.show');      //showing single package details to users


   
    //dynamic section for packages as well as destinations in index page
    Route::get('/', function () {
    $packages = (new PackageController)->packageuserlist1();
    $destinations = (new DestinationController)->destinationuserlist1();
    return view('index', compact('packages', 'destinations'));
});


    
    //destinations
    Route::get('dest',[DestinationController::class,'destinationuserlist'])->name('dest');                   // for  userside viewing destinations
    Route::view('adddestination','destination_manage')->name('adddestination.form');                         // admin form for adding destinations
    Route::post('destination',[DestinationController::class,'adddestinationadmin'])->name('adddestination.store');
    Route::get('destinationlist', [DestinationController::class, 'index'])->name('destinations');        // for adminside viewing destinations
    Route::get('destination/edit/{id}', [DestinationController::class, 'viewdata'])->name('destinations.edit');
    Route::post('destination/edit', [DestinationController::class, 'update'])->name('destinations.update');
    Route::get('delete-destination/{id}', [DestinationController::class, 'delete'])->name('destinations.delete');


    Route::get('destination/{id}', [DestinationController::class, 'show'])->name('destination.show'); //showing single destination details to users


});    








//User opens form → GET route loads the page.
//User fills form & submits → POST route processes data.
//If it's a static page → VIEW route directly loads blade file.


// Route::get('/packages',[PackageController::class,'index']);   This route makes your /packages page dynamic (fetches packages from DB).
//Without it, /packages would just show a static template and throw “Undefined variable $packages”.
//If we only used Route::view('packages','packages') → Blade is shown without data ($packages not defined).
//With Route::get('/packages',[PackageController::class,'index']) → Data is fetched from DB and injected into the Blade.



//Key idea:  Use <form> only when you are submitting data (Add, Update, Delete).For listing, use a normal <table> with <a> links.



//Guest visits /login (GET) → Sees login form.
//User submits /login-user (POST) → Validates email/password.
//If success → Store session → Redirect to /dashboard (or directly to /contact).
//Once logged in:
//They can visit /contact to add data.
//Middleware ensures /contact and /dashboard are locked for logged-in users only.





// packages_manage.blade.php (Form)
//        |
//        |  (1) User submits form → action="/package" (POST)
//        v
// ------------------------------
// Browser sends POST /package
// ------------------------------
//        |
//        v
// Route::post('package', [PackageController::class, 'addpackage'])
//        |
//        |  (2) Laravel matches route → runs addpackage()
//        v
// ------------------------------
// PackageController@addpackage
// ------------------------------
//        |
//        |  (3) Collects request data (country, price, image, …)
//        |  (4) Saves new package record in DB
//        |  (5) Redirects to /packages (list view)
//        v
// ------------------------------
// Route::get('/packages', [PackageController::class, 'index'])
// ------------------------------
//        |
//        v
// packages.blade.php
// (Lists all packages, including the new one)
