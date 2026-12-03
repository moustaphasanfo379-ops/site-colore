<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
   // $ncoli = 0;
   // return view('welcome',['ncoli'=>$ncoli]);
//});

//route::get('/rengister', function () {
    //return view('rengister');
//});
//Route::post('/register', function (Request $request) {dd($request->all());    return 'texte';});

//Route::get('/', function () {
   // return view('layout');
//});

//Route::get('/PostsController', function () {
    //return view('welcome');
//});

//Route::get('/ajouter', [PostsController::class, 'bonjour']);
//Route::get('/retirer', [PostsController::class, 'vues']);
// Route::get('/', [EtudiantController::class, 'index']);
Route::get('/', function () {
    return view('insription');
});//
use App\Http\Controllers\EleveController;

Route::get('/', [EleveController::class, 'index'])->name('eleves.index');
Route::post('/eleves', [EleveController::class, 'store'])->name('eleves.store');
?>
