<?php

use App\Livewire\Auth\Login;
use App\Livewire\Benefit\Index as BenefitIndex;
use App\Livewire\Category\Index as CategoryIndex;
use App\Livewire\Course\Assignment;
use App\Livewire\Course\Index as CourseIndex;
use App\Livewire\Course\Detail as CourseDetail;
use App\Livewire\Course\Live;
use App\Livewire\Course\Module as CourseModule;
use App\Livewire\Course\Quiz;
use App\Livewire\Course\Text;
use App\Livewire\Course\Video;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\LearningMode\Index as LearningModeIndex;
use App\Livewire\LearningOutcomes\Detail;
use App\Livewire\LearningOutcomes\ResourceOutcomes;
use App\Livewire\Mentor\Index as MentorIndex;
use App\Livewire\Order\Index as OrderIndex;
use App\Livewire\Type\Index as TypeIndex;
use App\Livewire\LearningOutcomes\Index as LearningOutcomesIndex;
use App\Livewire\User\Index;
use App\Livewire\Welcome;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

use App\Livewire\LessonType\Index as LessonTypeIndex;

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

// Route::get('/', Welcome::class);
Route::get('/login', Login::class)->name('login');

Route::middleware(['auth'])->group(function () {
    Route::get('/run-setup', function () {
        Artisan::call('storage:link');
        Artisan::call('optimize');

        return response()->json([
            'message' => 'Storage linked and app optimized successfully!'
        ]);
    });


    Route::get('/', DashboardIndex::class)->name('home');
    Route::get('/dashboard', DashboardIndex::class)->name('dashboard');
    Route::get('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    Route::get('/category', CategoryIndex::class);
    Route::get('/type', TypeIndex::class);
    Route::get('/learning-mode', LearningModeIndex::class);
    Route::get('/learning-outcomes', LearningOutcomesindex::class);
    Route::get('/learning-outcomes/{id}', Detail::class);
    Route::get('/learning-outcomes/{id}/resource/{scId}', ResourceOutcomes::class);
    Route::get('/benefit', BenefitIndex::class);

    Route::get('/order', OrderIndex::class);

    Route::get('/course', CourseIndex::class);
    Route::get('/course/{id}', CourseDetail::class);
    Route::get('/course/{id}/module/{moduleId}', CourseModule::class);
    Route::get('/course/{id}/module/{moduleId}/text/{scId}', Text::class);
    Route::get('/course/{id}/module/{moduleId}/video/{scId}', Video::class);
    Route::get('/course/{id}/module/{moduleId}/assignment/{scId}', Assignment::class);
    Route::get('/course/{id}/module/{moduleId}/quiz/{scId}', Quiz::class);
    Route::get('/course/{id}/module/{moduleId}/live/{scId}', Live::class);

    Route::get('/user', Index::class);

    Route::get('/mentor', MentorIndex::class);
});
