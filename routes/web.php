<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\CareScheduleController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\SupportTicketController;

// Главная
Route::get('/', function () { return view('welcome', ['featuredBreeds'=>\App\Models\Breed::orderBy('name')->limit(6)->get(), 'latestArticles'=>\App\Models\Article::latest()->limit(3)->get()]); });

// Дашборд
Route::get('/dashboard', function () { $user=request()->user(); return view('dashboard',['petCount'=>$user->pets()->count(),'healthCount'=>\App\Models\HealthRecord::whereIn('pet_id',$user->pets()->select('id'))->count(),'taskCount'=>\App\Models\CareSchedule::whereIn('pet_id',$user->pets()->select('id'))->where('is_completed',false)->count(),'recentPets'=>$user->pets()->orderByDesc('created_at')->limit(3)->get()]); })->middleware(['auth'])->name('dashboard');

// --- СТАТЬИ ---

// 1. Сначала статические маршруты (создание)
Route::middleware('auth')->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
});

// 2. Потом динамические (список и просмотр)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// --- ОСТАЛЬНЫЕ МАРШРУТЫ ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pets', PetController::class);
    Route::post('/pets/{pet}/health', [HealthRecordController::class, 'store'])->name('health.store');
    Route::post('/pets/{pet}/schedule', [CareScheduleController::class, 'store'])->name('schedule.store');

        // Тикеты
    Route::get('/tickets', [SupportTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [SupportTicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [SupportTicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}/edit', [SupportTicketController::class, 'edit'])->name('tickets.edit');
    Route::put('/tickets/{ticket}', [SupportTicketController::class, 'update'])->name('tickets.update');
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin', function () { return view('admin.dashboard'); })->name('admin.dashboard');
    });
});


// Справочник пород: чтение для всех, изменения — только для администратора
Route::get('/breeds', [\App\Http\Controllers\BreedController::class,'index'])->name('breeds.index');
Route::middleware(['auth','role:admin'])->group(function(){
 Route::get('/breeds/create',[\App\Http\Controllers\BreedController::class,'create'])->name('breeds.create');
 Route::post('/breeds',[\App\Http\Controllers\BreedController::class,'store'])->name('breeds.store');
 Route::get('/breeds/{breed}/edit',[\App\Http\Controllers\BreedController::class,'edit'])->name('breeds.edit');
 Route::put('/breeds/{breed}',[\App\Http\Controllers\BreedController::class,'update'])->name('breeds.update');
 Route::delete('/breeds/{breed}',[\App\Http\Controllers\BreedController::class,'destroy'])->name('breeds.destroy');
 Route::get('/admin/users',[\App\Http\Controllers\AdminUserController::class,'index'])->name('admin.users');
 Route::patch('/admin/users/{user}',[\App\Http\Controllers\AdminUserController::class,'update'])->name('admin.users.update');
 Route::get('/articles/{article}/edit',[\App\Http\Controllers\ArticleController::class,'edit'])->name('articles.edit');
 Route::put('/articles/{article}',[\App\Http\Controllers\ArticleController::class,'update'])->name('articles.update');
 Route::delete('/articles/{article}',[\App\Http\Controllers\ArticleController::class,'destroy'])->name('articles.destroy');
});
Route::middleware('auth')->group(function(){
 Route::delete('/pets/{pet}/health/{record}',[\App\Http\Controllers\HealthRecordController::class,'destroy'])->name('health.destroy');
 Route::patch('/pets/{pet}/schedule/{schedule}/toggle',[\App\Http\Controllers\CareScheduleController::class,'toggle'])->name('schedule.toggle');
 Route::delete('/pets/{pet}/schedule/{schedule}',[\App\Http\Controllers\CareScheduleController::class,'destroy'])->name('schedule.destroy');
});

require __DIR__.'/auth.php';