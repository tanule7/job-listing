<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\JobController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\BookmarkController;

// use App\Http\Middleware\LogRequest;


// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [JobController::class, 'search'])->name('jobs.search');
//pravimo middleware koji dozvoljava samo korisnicima koji su ulogovani da pristupr dole navedenim, a zatinm pravimo obican koji dodaje sve ostale jer ih ima 7 bez istih koje smo napravili za auth 
Route::resource('jobs', JobController::class)->middleware('auth')->only('create', 'edit', 'update', 'destroy');
Route::resource('jobs', JobController::class)->except('create', 'edit', 'update', 'destroy');


Route::middleware('guest')->group(function(){   // samo gost moze da ima pristuop loginu i registraciji 

    Route::get('/register', [RegisterController::class, 'register'])->name('register');//->middleware(LogRequest::class);
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');  // ovo je  kad submitujemo to 
    
    Route::get('/login', [LoginController::class, 'login'])->name('login');  //  ->middleware('guest');// ne zelimo rucno da omogucimo da ode na login ako je vec ulogovan                 //->middleware(LogRequest::class);
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
});


Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

Route::middleware('auth')->group(function(){ 
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/bookmarks/{job}', [BookmarkController::class, 'store'])->name('bookmarks.store');
    Route::delete('/bookmarks/{job}', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');


});

Route::post('/jobs/{job}/apply', [ApplicantController::class, 'store'])->name('aplicant.store')->middleware('auth');


// Route::get('/jobs', [JobController::class, 'index']);   //funckija koju ucitavamo
// Route::get('/jobs/create', [JobController::class, 'create']);
// Route::get('/jobs/{id}', [JobController::class, 'show']);   //kad imamo dinamicku vredbost to na kraj ruta staviti
// Route::post('/jobs', [JobController::class, 'store']);



// Route::get('/jobs', function () {   //ako napisemo u url /jobs ovo da se desi 
//     return view('jobs.index', [
//         'title' => 'Available jobss'                  //2. argument sluzi za promenlnive koje prenosimo u view 
//     ]);     // trazice view folder koji se zove jobs i njega ucitava na tom url 
// })->name('jobs');      //ovoj ruti cemo pristupiti preko promenljive jobs koju smo uneli 


// Route::get('/jobs', function () {  
//     $title = 'Available jobs';
//     $jobs = [
//         'Web Developer',
//         'Database Admin',
//         'Software Engineer',
//         'System Analyst'

//     ];
//     return view('jobs.index', compact('title', 'jobs'));    //3. nacin uz compact
// })->name('jobs');


    


// Route::get('/jobs/create', function () {   //ako napisemo u url /jobs ovo da se desi 
//     $title = "create it";

//     return view('jobs.create')->with('title', $title);     // trazice view folder koji se zove jobs i njega ucitava na tom url, 2. nacin za unos promenljivih 
// })->name('jobs.create');  


// Route::get('/tests', function () {
//     $url = route('jobs');    //time  pristupamo ruti koja se zove jobs
//     return "<a href='$url' >click here </a>";
// });

// Route::get('/test', function (Request $request) { //DEPENDENCY INJECTION
//     return [
//         'method' => $request->method(),
//         'url' => $request->url(),
//         'path' => $request->path(),
//         'fullUrl' => $request->fullUrl(),
//         'ip' => $request->ip(),
//         'userAgent' => $request->userAgent(),
//         'header' => $request->header(),
//     ];
// });

// Route::get('/users', function (Request $request) {
//     return $request->query('name');     //izvlacimo sta se nalazi u query(url param)   query/only/all opcije   has- gleda da li postoji
// });








// //izvlacenje dinamickog parameta 
// Route::get('/posts/{id}', function (string $id) {
//     return 'post' . $id;
// }); //->whereAlpha('id');   //ovde smo ogranicili na to da mora biti broj  / whereAlpha

// Route::get('/posts/{id}/comments/{commentId}', function (string $id, string $commentId) {  //automatski je povezan sa prvom , 1-1, 2-2 prom
//     return 'post ' . $id . '  ' . 'comment ' . $commentId;
// });


// Route::get('/kiki/{id}', function(string $id){    2. nacin 
//     return $id;
// })->where('id', '[a-zA-z]+');       za slova, a za brojeve [0-9]+ , drugi nacin 

// Route::get('/api/users', function(){    
//     return [
//         'name' => 'John Doe',    //sam prepozna da prav imo json 
//         'email' => 'john@gmail.com'
//     ];
// });