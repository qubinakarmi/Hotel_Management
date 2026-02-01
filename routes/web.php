<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\HomeController;



Route::get('/home',[AdminController::class,'index']);
Route::get('/',[AdminController::class,'home']);
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
Route::get('/create_room',[AdminController::class,'create_room'])->middleware(['auth','admin']);
Route::Post('/add_room',[AdminController::class,'add_room'])->middleware(['auth','admin']);
Route::get('/view_room',[AdminController::class,'view_room'])->middleware(['auth','admin']);
Route::get('/room_delete/{id}',[AdminController::class,'room_delete'])->middleware(['auth','admin']);
Route::get('/room_update/{id}',[AdminController::class,'room_update'])->middleware(['auth','admin']);
Route::post('/edit_room/{id}',[AdminController::class,'edit_room'])->middleware(['auth','admin']);
Route::get('/room_details/{id}',[HomeController::class,'room_details']);
Route::post('/add_booking/{id}',[HomeController::class,'add_booking']);
Route::get('/bookings',[HomeController::class,'bookings'])->middleware(['auth','admin']);
Route::get('/bookings_delete/{id}',[HomeController::class,'bookings_delete'])->middleware(['auth','admin']);
Route::get('/bookings_approved/{id}',[HomeController::class,'bookings_approved'])->middleware(['auth','admin']);
Route::get('/bookings_rejected/{id}',[HomeController::class,'bookings_rejected'])->middleware(['auth','admin']);
Route::get('/view_gallery',[AdminController::class,'view_gallery'])->middleware(['auth','admin']);
Route::post('/upload_gallery',[AdminController::class,'upload_gallery'])->middleware(['auth','admin']);
Route::get('/delete_gallery/{id}',[AdminController::class,'delete_gallery'])->middleware(['auth','admin']);
Route::post('/contact',[HomeController::class,'contact']);
Route::get('/all_message',[AdminController::class,'all_message'])->middleware(['auth','admin']);
Route::get('/send_mail/{id}',[AdminController::class,'send_mail'])->middleware(['auth','admin']);
Route::post('/mail/{id}',[AdminController::class,'mail'])->middleware(['auth','admin']);


Route::get('/our_rooms',[HomeController::class,'our_rooms']);
Route::get('/hotel_gallary',[HomeController::class,'hotel_gallary']);
Route::get('/contact_us',[HomeController::class,'contact_us']);












