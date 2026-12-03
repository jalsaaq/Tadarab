<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TraineeController;
use App\Http\Controllers\FinalEvaluationPdfController;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

// Portal picker (Employee vs Trainee) before any panel login.
Route::get('/', function () {
    if (session()->has('locale')) {
        app()->setLocale(session('locale'));
    }

    return view('welcome');
});

Route::get('/trainees', [TraineeController::class, 'index']);

// Final Evaluation PDF — shared across panels; authorization lives in the controller.
Route::get('/final-evaluations/{finalEvaluation}/pdf', [FinalEvaluationPdfController::class, 'show'])
    ->middleware(['web', 'auth'])
    ->name('final-evaluations.pdf');

Route::middleware(['web'])->get('/set-lang', function () {
    $currentLang = session('locale', 'en');
    $newLang = $currentLang === 'ar' ? 'en' : 'ar';
    
    session(['locale' => $newLang]);
    app()->setLocale($newLang);
    
    return redirect()->back();
});

// Azure SSO
Route::get('/auth/azure/redirect', function () {
    return Socialite::driver('azure')->redirect();
})->name('azure.login');

Route::get('/auth/azure/callback', function () {
    $azureUser = Socialite::driver('azure')->user();
    
    $user = User::updateOrCreate([
        'email' => $azureUser->email,
    ], [
        'name' => $azureUser->name,
        'password' => bcrypt(Str::password(16)), 
    ]);

    // New SSO accounts have no role; default to Trainee so canAccessPanel() is not a lockout.
    if ($user->wasRecentlyCreated && $user->roles()->doesntExist()) {
        $user->assignRole('Trainee');
    }

    Auth::login($user);

    if ($user->hasRole(['Super Admin', 'System Administrator'])) {
        return redirect('/admin');
    }

    if ($user->hasRole(['Department Manager', 'Unit Head', 'Supervisor', 'Mentor'])) {
        return redirect('/staff');
    }

    return redirect('/trainee');
});

// Pending-approval landing + logout
Route::middleware(['web'])->get('/pending-approval', function () {
    if (session()->has('locale')) {
        app()->setLocale(session('locale'));
    }
    return view('pending-approval');
})->name('pending-approval');

Route::post('/pending-logout', function () {
    // Return to the login of the panel that matches the user's role, not always Trainee.
    $user = Auth::user();
    $loginPath = '/trainee/login';

    if ($user?->hasRole(['Super Admin', 'System Administrator'])) {
        $loginPath = '/admin/login';
    } elseif ($user?->hasRole(['Department Manager', 'Unit Head', 'Supervisor', 'Mentor'])) {
        $loginPath = '/staff/login';
    }

    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect($loginPath);
})->name('pending.logout');