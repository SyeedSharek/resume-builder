<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Instructor\QnaController;
use App\Http\Controllers\Instructor\QuizController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\PayoutController;
use App\Http\Controllers\Instructor\AssignCertificate;
use App\Http\Controllers\Instructor\ChapterController;
use App\Http\Controllers\Instructor\EarningController;
use App\Http\Controllers\Instructor\ProfileController;
use App\Http\Controllers\Instructor\StudentController;
use App\Http\Controllers\Instructor\ProgressController;
use App\Http\Controllers\Instructor\AnalyticsController;
use App\Http\Controllers\Instructor\DashboardController;
use App\Http\Controllers\Instructor\AssignmentController;
use App\Http\Controllers\Instructor\CertificateController;
use App\Http\Controllers\Instructor\TestimonialController;
use App\Http\Controllers\Instructor\InstructorLessonController;

// Public instructor profile view (no auth required)
Route::get('instructor/profile/public/{user}', [ProfileController::class, 'publicView'])->name('instructor.profile.public');

Route::prefix('instructor')->middleware(['auth', 'instructor'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('instructor.dashboard');

    // Profile & Brand Management
    Route::resource('profile', ProfileController::class)->names([
        'index'   => 'instructor.profile.index',
        'create'  => 'instructor.profile.create',
        'store'   => 'instructor.profile.store',
        'show'    => 'instructor.profile.show',
        'edit'    => 'instructor.profile.edit',
        'update'  => 'instructor.profile.update',
        'destroy' => 'instructor.profile.destroy',
    ]);

    // Testimonials
    Route::get('testimonials/data', [TestimonialController::class, 'data'])->name('instructor.testimonials.data');
    Route::patch('testimonials/{testimonial}/toggle-status', [TestimonialController::class, 'toggleStatus'])->name('instructor.testimonials.toggle-status');
    Route::resource('testimonials', TestimonialController::class)->names('instructor.testimonials');

    // Course Management
    Route::patch('courses/{course}/toggle-publish', [CourseController::class, 'togglePublish'])->name('instructor.courses.toggle-publish');
    Route::get('courses/data', [CourseController::class, 'getCourseData'])->name('instructor.courses.data');
    Route::get('courses/export/{type}', [CourseController::class, 'export'])->name('instructor.courses.export');
    Route::resource('courses', CourseController::class)->names('instructor.courses');

    Route::get('chapters/data', [ChapterController::class, 'data'])->name('instructor.chapters.data');
    Route::resource('chapters', ChapterController::class)->names('instructor.chapters');

    Route::get('lessons/data', [InstructorLessonController::class, 'data'])->name('instructor.lessons.data');
    Route::resource('lessons', InstructorLessonController::class)->names('instructor.lessons');

    // Assessment & Content
    Route::get('assignments/data', [AssignmentController::class, 'data'])->name('instructor.assignments.data');
    Route::resource('assignments', AssignmentController::class)->names('instructor.assignments');

    Route::get('quizzes/data', [QuizController::class, 'data'])->name('instructor.quizzes.data');
    Route::resource('quizzes', QuizController::class)->names('instructor.quizzes');

    Route::get('certificates/data', [CertificateController::class, 'data'])->name('instructor.certificates.data');
    Route::get('certificates/{id}/download', [CertificateController::class, 'downloadPdf'])->name('instructor.certificates.download');
    Route::resource('certificates', CertificateController::class)->names('instructor.certificates');

    // Assign Certificates
    Route::get('certificates_assign', [AssignCertificate::class, 'index'])->name('instructor.certificates_assign.index');
    Route::post('certificates_store', [AssignCertificate::class, 'store'])->name('instructor.certificates.store');
    Route::get('course-students/{course}', [AssignCertificate::class, 'getCourseStudents'])->name('instructor.course.students');
    Route::get('certificates_create', [AssignCertificate::class, 'create'])->name('instructor.certificates.create');
    Route::get('certificates_show/{id}', [AssignCertificate::class, 'show'])->name('instructor.certificates_assign.show');





    // Helper route for getting course students
    Route::get('courses/{course}/students', [CourseController::class, 'getStudents'])->name('instructor.courses.students');

    // Student Management
    Route::get('students/debug', [StudentController::class, 'debug'])->name('instructor.students.debug');
    Route::get('students/data', [StudentController::class, 'data'])->name('instructor.students.data');
    Route::resource('students', StudentController::class)->names('instructor.students');

    Route::get('progress/data', [ProgressController::class, 'data'])->name('instructor.progress.data');
    Route::resource('progress', ProgressController::class)->names('instructor.progress');

    Route::get('qna/debug', [QnaController::class, 'debug'])->name('instructor.qna.debug');
    Route::get('qna/data', [QnaController::class, 'data'])->name('instructor.qna.data');
    Route::resource('qna', QnaController::class)->names('instructor.qna');
    //

    // Analytics & Finance
    Route::get('analytics/data', [AnalyticsController::class, 'data'])->name('instructor.analytics.data');
    Route::resource('analytics', AnalyticsController::class)->names('instructor.analytics');

    Route::get('earnings/data', [EarningController::class, 'data'])->name('instructor.earnings.data');
    Route::resource('earnings', EarningController::class)->names('instructor.earnings');

    Route::get('payouts/data', [PayoutController::class, 'data'])->name('instructor.payouts.data');
    Route::resource('payouts', PayoutController::class)->names('instructor.payouts');
});
