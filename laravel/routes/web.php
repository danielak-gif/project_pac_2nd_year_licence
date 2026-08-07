<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EscaleController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('welcome');
})->name('site.view');

Route::get('/404', function(){
    return view('/errors/404');
});


Route::middleware('guest')->group(function() {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('auth.login');
    
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'doLogin'])->name('login.submit');
  
    Route::get('/forgotpassword', [App\Http\Controllers\AuthController::class, 'forgotpassword'])->name('auth.forgotpassword');
    
    Route::post('/forgotpassword', [App\Http\Controllers\AuthController::class, 'doforgotpassword'])->name('forgotpassword.submit');

    Route::get('/verify-email', [App\Http\Controllers\AuthController::class, 'verifyemail'])->name('auth.verify-email');

    Route::post('/verify-email', [App\Http\Controllers\AuthController::class, 'doverifyemail'])->name('verifyemail.submit');
    
    Route::get('/reset_password', [App\Http\Controllers\AuthController::class, 'resetpassword'])->name('auth.resetpassword');
});

Route::middleware('auth')->group(function () { 
    Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
});


Route::middleware(['auth', 'can:manage-users'])->group(function () {

    Route::get('/update-user/{id}', [App\Http\Controllers\ConfigUserController::class, 'update_user']);

    Route::get('/delete-user/{id}', [App\Http\Controllers\ConfigUserController::class, 'delete_user']);

    Route::get('/config-user', [App\Http\Controllers\ConfigUserController::class, 'liste_user']);

    Route::post('/add-user', [App\Http\Controllers\ConfigUserController::class, 'index']);

    Route::post('/add-user', [App\Http\Controllers\ConfigUserController::class, 'index']);
    
    Route::post('/update-user/traitement', [App\Http\Controllers\ConfigUserController::class, 'update_user_traitement']);

});


Route::middleware(['auth', 'can:create-export-project'])->group(function () { 
    Route::get('/predict', function() {
        return view('predict');
    })->name('predict.view');

    Route::post('/project', [App\Http\Controllers\ProjectController::class, 'new_project'])->name('newproject');

    Route::get('/project-year', function() {
        return view('/project/year');
    })->name('yearproject');

    Route::get('/project-year', function() {return view('/project/year');})->name('yearproject');

});


Route::middleware(['auth', 'can:view-prediction'])->group(function () { 
    Route::get('/predict', function() {
        return view('predict');
    })->name('predict.view');

    Route::get('/project', function() {
        return view('/project/index');
    })->name('project.index');
    
    Route::post('/project', [App\Http\Controllers\ProjectController::class, 'new_project'])->name('newproject');

    

    Route::get('/project-month', [App\Http\Controllers\ProjectController::class, 'show'])->name('monthproject');

    Route::get('/project-sidebar', function() {
        return view('/components/prediction-sidebar');
    })->name('sidebar.index');

});

Route::middleware(['auth', 'can:view-model-performance'])->group(function () { 
    Route::get('/info-model', function () {
        return view('info-modele');
    })->name('info-model.view');
});





  


