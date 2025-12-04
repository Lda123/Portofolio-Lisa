<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\ContactMessageController;    
use App\Http\Controllers\Admin\SettingController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('experiences', ExperienceController::class);
    Route::resource('certificates', CertificateController::class);
    
    Route::get('contact', [ContactMessageController::class, 'index'])->name('contact.index');
    Route::get('contact/{message}', [ContactMessageController::class, 'show'])->name('contact.show');
    Route::delete('contact/{message}', [ContactMessageController::class, 'destroy'])->name('contact.destroy');
    
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});