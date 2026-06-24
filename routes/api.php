<?php

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Shared\NotificationApiController;
use App\Http\Controllers\Api\V1\Student\AiApiController as StudentAiApiController;
use App\Http\Controllers\Api\V1\SuperAdmin\SuperAdminApiController;
use App\Http\Controllers\Api\V1\Student\LessonController as StudentLessonController;
use App\Http\Controllers\Api\V1\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Api\V1\Chat\ChatApiController;
use App\Http\Controllers\Api\V1\Parent\ParentApiController;
use App\Http\Controllers\Api\V1\Student\StudentHomeController;
use App\Http\Controllers\Api\V1\Student\SubjectController as StudentSubjectController;
use App\Http\Controllers\Api\V1\Student\LiveClassApiController as StudentLiveClassApiController;
use App\Http\Controllers\Api\V1\Teacher\LiveClassApiController as TeacherLiveClassApiController;
use App\Http\Controllers\Api\V1\Teacher\TeacherController as TeacherApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/ping', fn () => response()->json([
        'success' => true,
        'data' => ['service' => 'bodhira-api', 'time' => now()->toIso8601String()],
    ]));

    Route::prefix('auth')->group(function () {
        Route::middleware('throttle:auth')->group(function () {
            Route::post('register', [AuthController::class, 'register']);
            Route::post('login', [AuthController::class, 'login']);
            Route::post('otp/verify', [AuthController::class, 'verifyOtp']);
        });
        Route::post('otp/send', [AuthController::class, 'sendOtp'])->middleware('throttle:otp');

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('logout-all', [AuthController::class, 'logoutAll']);
        });
    });

    // Shared (any authenticated user)
    Route::middleware(['auth:sanctum'])->prefix('me')->group(function () {
        Route::get('notifications', [NotificationApiController::class, 'index']);
        Route::post('notifications/{id}/read', [NotificationApiController::class, 'markRead']);
        Route::post('notifications/read-all', [NotificationApiController::class, 'markAllRead']);
    });

    // Role-gated example stubs — to be filled out in later phases.
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::middleware('role:student')->prefix('student')->group(function () {
            Route::get('home', [StudentHomeController::class, 'home']);
            Route::get('profile', [StudentHomeController::class, 'profile']);
            Route::get('badges', [StudentHomeController::class, 'badges']);

            Route::get('subjects', [StudentSubjectController::class, 'index']);
            Route::get('subjects/{subject}', [StudentSubjectController::class, 'show']);

            Route::get('chapters/{chapter}/lessons', [StudentLessonController::class, 'index']);
            Route::get('lessons/{lesson}', [StudentLessonController::class, 'show']);
            Route::post('lessons/{lesson}/progress', [StudentLessonController::class, 'progress']);

            Route::get('quizzes', [StudentQuizController::class, 'index']);
            Route::get('quizzes/{quiz}', [StudentQuizController::class, 'show']);
            Route::post('quizzes/{quiz}/start', [StudentQuizController::class, 'start']);
            Route::post('attempts/{attempt}/answer', [StudentQuizController::class, 'answer']);
            Route::post('attempts/{attempt}/submit', [StudentQuizController::class, 'submit']);

            Route::middleware('throttle:ai')->group(function () {
                Route::get('ai/sessions', [StudentAiApiController::class, 'sessions']);
                Route::post('ai/sessions', [StudentAiApiController::class, 'startSession']);
                Route::get('ai/sessions/{session}', [StudentAiApiController::class, 'show']);
                Route::post('ai/sessions/{session}/messages', [StudentAiApiController::class, 'reply']);
                Route::get('ai/recommendations', [StudentAiApiController::class, 'recommendations']);
            });

            Route::get('live-classes', [StudentLiveClassApiController::class, 'index']);
            Route::get('live-classes/{live}', [StudentLiveClassApiController::class, 'show']);
            Route::post('live-classes/{live}/join', [StudentLiveClassApiController::class, 'join']);
        });
        Route::middleware('role:teacher')->prefix('teacher')->group(function () {
            Route::get('home', [TeacherApiController::class, 'home']);

            Route::get('classes', [TeacherApiController::class, 'classes']);
            Route::get('classes/{class}', [TeacherApiController::class, 'classShow']);

            Route::get('classes/{class}/attendance', [TeacherApiController::class, 'attendance']);
            Route::post('classes/{class}/attendance', [TeacherApiController::class, 'saveAttendance']);

            Route::get('assignments', [TeacherApiController::class, 'assignments']);
            Route::post('assignments', [TeacherApiController::class, 'createAssignment']);
            Route::get('assignments/{assignment}', [TeacherApiController::class, 'assignmentDetail']);
            Route::post('submissions/{submission}/grade', [TeacherApiController::class, 'gradeSubmission']);

            Route::get('quizzes', [TeacherApiController::class, 'quizzes']);
            Route::get('quizzes/{quiz}/analytics', [TeacherApiController::class, 'quizAnalytics']);

            Route::get('live-classes', [TeacherLiveClassApiController::class, 'index']);
            Route::post('live-classes', [TeacherLiveClassApiController::class, 'store']);
            Route::get('live-classes/{live}', [TeacherLiveClassApiController::class, 'show']);
            Route::post('live-classes/{live}/cancel', [TeacherLiveClassApiController::class, 'cancel']);
        });
        // Parent ↔ teacher direct messaging (shared by both roles).
        Route::middleware('role:teacher,parent')->prefix('chat')->group(function () {
            Route::get('/', [ChatApiController::class, 'index']);
            Route::get('contacts', [ChatApiController::class, 'contacts']);
            Route::post('with-teacher/{student}', [ChatApiController::class, 'withTeacher']);
            Route::post('with-parent/{student}', [ChatApiController::class, 'withParent']);
            Route::get('{conversation}', [ChatApiController::class, 'show']);
            Route::post('{conversation}/messages', [ChatApiController::class, 'send'])->middleware('throttle:60,1');
        });

        Route::middleware('role:parent')->prefix('parent')->group(function () {
            Route::get('home', [ParentApiController::class, 'home']);
            Route::get('children', [ParentApiController::class, 'children']);
            Route::get('children/{student}', [ParentApiController::class, 'child']);
            Route::get('children/{student}/attendance', [ParentApiController::class, 'attendance']);
            Route::get('children/{student}/performance', [ParentApiController::class, 'performance']);
            Route::get('children/{student}/assignments', [ParentApiController::class, 'assignments']);
        });
        Route::middleware('role:admin,super_admin')->prefix('admin')->group(function () {
            Route::get('home', [AdminApiController::class, 'home']);

            Route::get('users', [AdminApiController::class, 'users']);
            Route::post('users', [AdminApiController::class, 'createUser']);
            Route::patch('users/{user}', [AdminApiController::class, 'updateUser']);
            Route::post('users/{user}/toggle', [AdminApiController::class, 'toggleUser']);

            Route::get('classes', [AdminApiController::class, 'classes']);
            Route::post('classes', [AdminApiController::class, 'createClass']);
            Route::get('classes/{class}', [AdminApiController::class, 'classShow']);
            Route::post('classes/{class}/students', [AdminApiController::class, 'enrollStudent']);
            Route::delete('classes/{class}/students/{student}', [AdminApiController::class, 'unenrollStudent']);
            Route::post('classes/{class}/subjects', [AdminApiController::class, 'linkSubject']);
            Route::delete('classes/{class}/subjects/{subject}', [AdminApiController::class, 'unlinkSubject']);

            Route::get('subjects', [AdminApiController::class, 'subjects']);
            Route::post('subjects', [AdminApiController::class, 'createSubject']);
            Route::patch('subjects/{subject}', [AdminApiController::class, 'updateSubject']);
            Route::delete('subjects/{subject}', [AdminApiController::class, 'deleteSubject']);

            Route::get('analytics', [AdminApiController::class, 'analytics']);
        });

        Route::middleware('role:super_admin')->prefix('super')->group(function () {
            Route::get('home', [SuperAdminApiController::class, 'home']);
            Route::get('schools', [SuperAdminApiController::class, 'schools']);
            Route::post('schools', [SuperAdminApiController::class, 'createSchool']);
            Route::get('schools/{school}', [SuperAdminApiController::class, 'schoolShow']);
            Route::patch('schools/{school}', [SuperAdminApiController::class, 'updateSchool']);
            Route::post('schools/{school}/toggle', [SuperAdminApiController::class, 'toggleSchool']);
            Route::get('users', [SuperAdminApiController::class, 'users']);
            Route::get('revenue', [SuperAdminApiController::class, 'revenue']);
            Route::get('ai-usage', [SuperAdminApiController::class, 'aiUsage']);
            Route::get('health', [SuperAdminApiController::class, 'health']);
        });
    });
});
