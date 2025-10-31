 <?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RemarksController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\tester\TestingController as TesterTestingController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\ProductController as ProductTestingController;
use App\Http\Controllers\Manager\TestingController as ManagerTestingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminContactController;



//-----------------
// Contact Routes
//----------------
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

// Only logged-in users can submit contact form
Route::middleware(['auth'])->group(function () {
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
});

//-----------------
// public Routes
//----------------

Route::get('/', function () {
    return view('welcome');
});

// Dashboard (only authenticated & verified)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//-----------------
// Guest Routes
//----------------

Route::middleware('guest')->group(function () {

Route::get('/register', function() {
    return redirect()->route('login'); // ya abort(404);
});
Route::post('/register', function() {
    return redirect()->route('login'); // ya abort(404);
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

//-----------------
// Authenticated Routes
//----------------

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});


//-----------------
// Admin Routes
//----------------

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function() {
    
    Route::resource('testings', TestingController::class);     
    Route::resource('products', ProductController::class);
    Route::resource('users', UserController::class);

//admin contact us route
    Route::get('/admin/contacts', [AdminContactController::class, 'index'])->name('admin.contacts');

// Extra actions
    Route::post('testings/{id}/remake', [App\Http\Controllers\TestingController::class, 'remake'])
        ->name('testings.remake');
    Route::post('testings/{id}/send-to-cpri', [App\Http\Controllers\TestingController::class, 'sendToCPRI'])
        ->name('testings.sendToCPRI');


});



Route::middleware(['auth','role:tester'])->prefix('tester')->name('tester.')->group(function() {

    // List and search testings
    Route::get('testings/search', [TesterTestingController::class,'search'])->name('testings.search');

    // Resource routes (index, show, edit, update)
    Route::resource('testings', TesterTestingController::class)->only(['index','show','edit','update']);

    // Remarks routes
    Route::get('remarks/create/{testing_id}', [RemarksController::class,'create'])->name('remarks.create');
    Route::post('remarks/store', [RemarksController::class,'store'])->name('remarks.store');
});













// Manager routes
Route::middleware(['auth','role:manager'])->prefix('manager')->name('manager.')->group(function() {
    Route::get('dashboard', [App\Http\Controllers\Manager\DashboardController::class, 'index'])->name('dashboard');

    // Manager only views testings/products
    Route::get('testings', [App\Http\Controllers\Manager\TestingController::class, 'index'])->name('testings.index');
    Route::get('testings/search', [App\Http\Controllers\Manager\TestingController::class, 'search'])->name('testings.search');
    Route::get('testings/{id}', [App\Http\Controllers\Manager\TestingController::class, 'show'])->name('testings.show');



    Route::get('products', [App\Http\Controllers\Manager\ProductController::class, 'index'])->name('products.index');
    Route::get('products/{id}', [App\Http\Controllers\Manager\ProductController::class, 'show'])->name('products.show');
});

require __DIR__.'/auth.php';

?> 