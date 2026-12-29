<?php

use App\Http\Controllers\{AdminAppointmentController, AdminController, AdminDoctorController, AppointmentController, AvailabilityController, DoctorController, EmailSettingsController, PatientController, PaymentController, PaymentSettingsController, ProfileController, ReviewController, SpecialtyController};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['doctors'=>\App\Models\Doctor::with(['user','specialty'])->withAvg('reviews','rating')->withCount('reviews')->where('is_active',true)->take(6)->get(), 'specialties'=>\App\Models\Specialty::where('is_active',true)->take(8)->get()]);
})->name('home');
Route::get('/medecins',[DoctorController::class,'index'])->name('doctors.index');
Route::get('/medecins/{doctor}',[DoctorController::class,'show'])->name('doctors.show');
Route::get('/medecins/{doctor}/creneaux',[AppointmentController::class,'slots'])->name('appointments.slots');
Route::view('/mentions-legales', 'legal.mentions')->name('legal.mentions');
Route::view('/politique-de-confidentialite', 'legal.privacy')->name('legal.privacy');
Route::get('/patient/paiement/retour', [PaymentController::class, 'return'])->name('payments.return');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => match(auth()->user()->role) {'admin'=>redirect()->route('admin.dashboard'),'doctor'=>redirect()->route('doctor.dashboard'),default=>redirect()->route('patient.dashboard') })->name('dashboard');
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function(){
        Route::get('/',[AdminController::class,'index'])->name('dashboard');
        Route::resource('specialites',SpecialtyController::class)->names('specialties');
        Route::resource('medecins',AdminDoctorController::class)->except(['show','destroy'])->names('doctors')->parameters(['medecins' => 'doctor']);
        Route::patch('/medecins/{doctor}/statut',[AdminDoctorController::class,'toggle'])->name('doctors.toggle');
        Route::get('/rendez-vous',[AdminAppointmentController::class,'index'])->name('appointments.index');
        Route::patch('/rendez-vous/{appointment}/statut',[AppointmentController::class,'updateStatus'])->name('appointments.status');
        Route::get('/email',[EmailSettingsController::class,'edit'])->name('email.edit');
        Route::post('/email',[EmailSettingsController::class,'update'])->name('email.update');
        Route::post('/email/test',[EmailSettingsController::class,'test'])->middleware('throttle:6,1')->name('email.test');
        Route::get('/paiement',[PaymentSettingsController::class,'edit'])->name('payment.edit');
        Route::post('/paiement',[PaymentSettingsController::class,'update'])->name('payment.update');
        Route::post('/paiement/test',[PaymentSettingsController::class,'test'])->middleware('throttle:10,1')->name('payment.test');
    });
    Route::middleware('doctor')->prefix('medecin')->name('doctor.')->group(function(){Route::get('/',[DoctorController::class,'dashboard'])->name('dashboard'); Route::get('/disponibilites',[AvailabilityController::class,'edit'])->name('availability.edit'); Route::put('/disponibilites',[AvailabilityController::class,'update'])->name('availability.update'); Route::patch('/profil',[DoctorController::class,'updateProfile'])->name('profile.update'); Route::patch('/rendez-vous/{appointment}/statut',[AppointmentController::class,'updateStatus'])->name('appointments.status');});
    Route::middleware('patient')->prefix('patient')->name('patient.')->group(function(){
        Route::get('/',[PatientController::class,'dashboard'])->name('dashboard');
        Route::post('/medecins/{doctor}/rendez-vous',[AppointmentController::class,'store'])->name('appointments.store');
        Route::patch('/rendez-vous/{appointment}/annuler',[AppointmentController::class,'cancel'])->name('appointments.cancel');
        Route::get('/rendez-vous/{appointment}/paiement',[PaymentController::class,'show'])->name('appointments.payment.show');
        Route::post('/rendez-vous/{appointment}/paiement',[PaymentController::class,'store'])->middleware('throttle:15,1')->name('appointments.payment.store');
        Route::post('/medecins/{doctor}/avis',[ReviewController::class,'store'])->name('reviews.store');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
