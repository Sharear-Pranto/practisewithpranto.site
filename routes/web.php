<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ModeratorController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\HealthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\ExamAnalyticsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\AnswerSheetController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PaperController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Student\AuthController as StudentAuthController;
use App\Http\Controllers\Student\PortalController;
use App\Http\Controllers\Student\StudyController;
use App\Http\Controllers\Student\ExamController as StudentExamController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Middleware\StaffAccess;
use App\Http\Middleware\StudentAccess;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\User;
use App\Support\CourseScope;
use Illuminate\Support\Facades\Route;

// $staff() = any signed-in, active Admin or Moderator.
// $staff('a', 'b') = the same, who also holds permission a OR b (the Admin always passes).
$staff = fn (string ...$permissions) => StaffAccess::class . ($permissions ? ':' . implode(',', $permissions) : '');

// {moderator} and {student} only ever resolve to accounts of that kind.
Route::bind('moderator', fn ($value) => User::where('role', User::ROLE_MODERATOR)->findOrFail($value));
Route::bind('student', fn ($value) => User::where('role', User::ROLE_STUDENT)->findOrFail($value));

// A question or chapter link only opens for people whose courses include its chapter (moderators limited to courses).
Route::bind('question', function ($value) {
    $question = Question::findOrFail($value);

    abort_unless(
        CourseScope::canUseChapter(auth()->user(), $question->chapter_id),
        403,
        'This question belongs to a course you are not assigned to.'
    );

    return $question;
});

Route::bind('chapter', function ($value) {
    $chapter = Chapter::findOrFail($value);

    abort_unless(
        CourseScope::canUseChapter(auth()->user(), $chapter->id),
        403,
        'This chapter belongs to a course you are not assigned to.'
    );

    return $chapter;
});

// ------------------------------------------------------------------- home
Route::get('/', function () {
    $user = auth()->user();

    if ($user) {
        return redirect()->route($user->isStudent() ? 'student.dashboard' : 'admin.dashboard');
    }

    return view('portal');
});

// ------------------------------------------------------------ admin area
Route::prefix('admin')->name('admin.')->group(function () use ($staff) {
    Route::get('/', [AuthController::class, 'entry'])->name('entry');

    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.store');

    Route::middleware($staff())->group(function () use ($staff) {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('account', [AccountController::class, 'edit'])->name('account');
        Route::put('account', [AccountController::class, 'update'])->name('account.update');

        // moderators
        Route::get('moderators', [ModeratorController::class, 'index'])
            ->middleware($staff('moderators.add', 'moderators.remove'))->name('moderators.index');
        Route::get('moderators/create', [ModeratorController::class, 'create'])
            ->middleware($staff('moderators.add'))->name('moderators.create');
        Route::post('moderators', [ModeratorController::class, 'store'])
            ->middleware($staff('moderators.add'))->name('moderators.store');
        Route::get('moderators/{moderator}/edit', [ModeratorController::class, 'edit'])
            ->middleware($staff('admin.full'))->name('moderators.edit');
        Route::put('moderators/{moderator}', [ModeratorController::class, 'update'])
            ->middleware($staff('admin.full'))->name('moderators.update');
        Route::post('moderators/{moderator}/status', [ModeratorController::class, 'status'])
            ->middleware($staff('admin.full'))->name('moderators.status');
        Route::delete('moderators/{moderator}', [ModeratorController::class, 'destroy'])
            ->middleware($staff('moderators.remove'))->name('moderators.destroy');

        // courses
        Route::middleware($staff('courses.manage'))->group(function () {
            Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
            Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
            Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
            Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
            Route::get('courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
            Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
            Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        });

        // who has access to which course (either permission is enough)
        Route::middleware($staff('courses.manage', 'students.manage'))->group(function () {
            Route::post('courses/{course}/students', [CourseController::class, 'enroll'])->name('courses.enroll');
            Route::delete('courses/{course}/students/{student}', [CourseController::class, 'unenroll'])->name('courses.unenroll');
            Route::post('students/{student}/courses', [StudentController::class, 'enroll'])->name('students.enroll');
            Route::delete('students/{student}/courses/{course}', [StudentController::class, 'unenroll'])->name('students.unenroll');
        });

        // examinations
        Route::get('exams', [ExamController::class, 'index'])
            ->middleware($staff('exams.create', 'exams.publish', 'exams.delete'))->name('exams.index');

        Route::middleware($staff('exams.create'))->group(function () {
            Route::get('exams/create', [ExamController::class, 'create'])->name('exams.create');
            Route::post('exams', [ExamController::class, 'store'])->name('exams.store');
            Route::get('exams/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');
            Route::put('exams/{exam}', [ExamController::class, 'update'])->name('exams.update');
            Route::post('exams/{exam}/questions', [ExamController::class, 'addQuestions'])->name('exams.questions.add');
            Route::post('exams/{exam}/questions/random', [ExamController::class, 'randomPick'])->name('exams.questions.random');
            Route::post('exams/{exam}/questions/remove', [ExamController::class, 'removeQuestions'])->name('exams.questions.remove');
        });

        Route::middleware($staff('exams.create', 'exams.publish', 'exams.delete'))->group(function () {
            Route::get('exams/{exam}', [ExamController::class, 'show'])->name('exams.show');
            Route::get('exams/{exam}/preview', [ExamController::class, 'preview'])->name('exams.preview');
            Route::get('exams/{exam}/versions/{version}', [ExamController::class, 'version'])->name('exams.version');
            Route::get('exams/{exam}/attempts/{attempt}', [ExamController::class, 'attempt'])->name('exams.attempt');
        });

        Route::middleware($staff('exams.publish'))->group(function () {
            Route::post('exams/{exam}/publish', [ExamController::class, 'publish'])->name('exams.publish');
            Route::post('exams/{exam}/unpublish', [ExamController::class, 'unpublish'])->name('exams.unpublish');
            Route::post('exams/{exam}/cancel', [ExamController::class, 'cancel'])->name('exams.cancel');
        });

        Route::delete('exams/{exam}', [ExamController::class, 'destroy'])
            ->middleware($staff('exams.delete'))->name('exams.destroy');
        // results
        Route::middleware($staff('results.view'))->group(function () {
            Route::get('results', [ResultController::class, 'index'])->name('results.index');
            Route::get('results/{attempt}', [ResultController::class, 'show'])->name('results.show');
            Route::get('exams/{exam}/analytics', [ExamAnalyticsController::class, 'show'])->name('exams.analytics');
        });
        Route::post('results/{attempt}/adjust', [ResultController::class, 'adjust'])
            ->middleware($staff('results.adjust'))->name('results.adjust');
        // activity log and notifications
        Route::get('logs', [LogController::class, 'index'])->middleware($staff('logs.view'))->name('logs.index');
        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::get('notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
        Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read');
        Route::get('notifications/feed', [NotificationController::class, 'feed'])->middleware('throttle:120,1')->name('notifications.feed');
        // backups and system health (the controllers allow the Admin only)
        Route::middleware($staff('admin.full'))->group(function () {
            Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
            Route::post('backups', [BackupController::class, 'store'])->name('backups.store');
            Route::post('backups/upload', [BackupController::class, 'upload'])->name('backups.upload');
            Route::get('backups/{name}/download', [BackupController::class, 'download'])->name('backups.download');
            Route::post('backups/{name}/restore', [BackupController::class, 'restore'])->name('backups.restore');
            Route::delete('backups/{name}', [BackupController::class, 'destroy'])->name('backups.destroy');
            Route::get('health', [HealthController::class, 'index'])->name('health.index');
        });
        // active student sessions
        Route::middleware($staff('students.manage'))->group(function () {
            Route::get('sessions', [\App\Http\Controllers\Admin\SessionController::class, 'index'])->name('sessions.index');
            Route::post('sessions/{studentId}/end', [\App\Http\Controllers\Admin\SessionController::class, 'end'])->whereNumber('studentId')->name('sessions.end');
        });
        // student comments
        Route::middleware($staff('comments.manage'))->group(function () {
            Route::get('comments', [\App\Http\Controllers\Admin\CommentController::class, 'index'])->name('comments.index');
            Route::post('comments/settings', [\App\Http\Controllers\Admin\CommentController::class, 'settings'])->name('comments.settings');
            Route::get('comments/feed', [\App\Http\Controllers\Admin\CommentController::class, 'feed'])->middleware('throttle:120,1')->name('comments.feed');
            Route::get('comments/{comment}/feed', [\App\Http\Controllers\Admin\CommentController::class, 'threadFeed'])->whereNumber('comment')->middleware('throttle:120,1')->name('comments.thread_feed');
            Route::get('comments/{comment}', [\App\Http\Controllers\Admin\CommentController::class, 'show'])->whereNumber('comment')->name('comments.show');
            Route::post('comments/{comment}/reply', [\App\Http\Controllers\Admin\CommentController::class, 'reply'])->whereNumber('comment')->middleware('throttle:60,1')->name('comments.reply');
            Route::post('comments/{comment}/hide', [\App\Http\Controllers\Admin\CommentController::class, 'hide'])->whereNumber('comment')->name('comments.hide');
            Route::delete('comments/{comment}', [\App\Http\Controllers\Admin\CommentController::class, 'destroy'])->whereNumber('comment')->name('comments.destroy');
        });
        // students
        Route::middleware($staff('students.manage'))->group(function () {
            Route::get('students', [StudentController::class, 'index'])->name('students.index');
            Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');
            Route::post('students/{student}/status', [StudentController::class, 'status'])->name('students.status');
            Route::post('students/{student}/password', [StudentController::class, 'password'])->name('students.password');
            Route::post('students/{student}/phone', [StudentController::class, 'phone'])->name('students.phone');
            Route::post('students/{student}/recovery-email/remove', [StudentController::class, 'removeEmail'])->name('students.email.remove');
            Route::delete('students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
            Route::post('students/{studentId}/restore', [StudentController::class, 'restore'])->whereNumber('studentId')->name('students.restore');
        });
    });
});

// --------------------------------------------------------- student portal
Route::prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentAuthController::class, 'entry'])->name('entry');

    Route::get('register', [StudentAuthController::class, 'showRegister'])->name('register');
    Route::post('register', [StudentAuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('login', [StudentAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [StudentAuthController::class, 'login'])->middleware('throttle:20,1')->name('login.store');
    Route::get('forgot-password', [StudentAuthController::class, 'showForgot'])->name('forgot');
    Route::post('forgot-password', [StudentAuthController::class, 'sendReset'])->middleware('throttle:5,1')->name('forgot.send');
    Route::get('reset-password', [StudentAuthController::class, 'showReset'])->name('reset');
    Route::post('reset-password', [StudentAuthController::class, 'reset'])->middleware('throttle:10,1')->name('reset.update');

    Route::middleware(StudentAccess::class)->group(function () {
        Route::post('logout', [StudentAuthController::class, 'logout'])->name('logout');
        Route::get('ping', \App\Http\Controllers\Student\PingController::class)->middleware('throttle:90,1')->name('ping');
        Route::get('welcome', [PortalController::class, 'welcome'])->name('welcome');
        Route::get('dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('courses/{course}', [PortalController::class, 'course'])->name('course');
        Route::get('account', [PortalController::class, 'account'])->name('account');
        Route::put('account', [PortalController::class, 'updateAccount'])->name('account.update');

        Route::get('practice', [\App\Http\Controllers\Student\PracticeController::class, 'index'])->name('practice');
        Route::post('practice/start', [\App\Http\Controllers\Student\PracticeController::class, 'start'])->name('practice.start');
        Route::get('practice/run', [\App\Http\Controllers\Student\PracticeController::class, 'run'])->name('practice.run');
        Route::get('practice/state', [\App\Http\Controllers\Student\PracticeController::class, 'state'])->name('practice.state');
        Route::post('practice/next', [\App\Http\Controllers\Student\PracticeController::class, 'next'])->middleware('throttle:240,1')->name('practice.next');
        Route::post('practice/goto', [\App\Http\Controllers\Student\PracticeController::class, 'jump'])->middleware('throttle:240,1')->name('practice.jump');
        Route::post('practice/answer', [\App\Http\Controllers\Student\PracticeController::class, 'answer'])->middleware('throttle:240,1')->name('practice.answer');
        Route::post('practice/flag', [\App\Http\Controllers\Student\PracticeController::class, 'flag'])->middleware('throttle:240,1')->name('practice.flag');
        Route::post('practice/finish', [\App\Http\Controllers\Student\PracticeController::class, 'finish'])->name('practice.finish');

        Route::get('questions', [\App\Http\Controllers\Student\QaController::class, 'index'])->name('questions');
        Route::get('progress', [StudyController::class, 'progress'])->name('progress');

        Route::get('exams', [StudentExamController::class, 'index'])->name('exams');
        Route::get('exams/{exam}', [StudentExamController::class, 'show'])->name('exams.show');
        Route::post('exams/{exam}/start', [StudentExamController::class, 'start'])->middleware('throttle:20,1')->name('exams.start');
        Route::get('exams/{exam}/take', [StudentExamController::class, 'take'])->name('exams.take');
        Route::post('exams/{exam}/answer', [StudentExamController::class, 'answer'])->middleware('throttle:240,1')->name('exams.answer');
        Route::post('exams/{exam}/heartbeat', [StudentExamController::class, 'heartbeat'])->middleware('throttle:120,1')->name('exams.heartbeat');
        Route::post('exams/{exam}/event', [StudentExamController::class, 'event'])->middleware('throttle:120,1')->name('exams.event');
        Route::post('exams/{exam}/submit', [StudentExamController::class, 'submit'])->middleware('throttle:20,1')->name('exams.submit');
        Route::get('exams/{exam}/submitted', [StudentExamController::class, 'submitted'])->name('exams.submitted');
        Route::get('exams/{exam}/review', [StudentExamController::class, 'review'])->name('exams.review');
        Route::get('results', [StudentExamController::class, 'results'])->name('results');

        Route::get('inbox', [\App\Http\Controllers\Student\CommentController::class, 'inbox'])->name('inbox');
        Route::get('inbox/feed', [\App\Http\Controllers\Student\CommentController::class, 'inboxFeed'])->middleware('throttle:120,1')->name('inbox.feed');
        Route::get('comments/thread', [\App\Http\Controllers\Student\CommentController::class, 'thread'])->name('comments.thread');
        Route::post('comments', [\App\Http\Controllers\Student\CommentController::class, 'store'])->middleware('throttle:30,1')->name('comments.store');
        Route::post('comments/edit', [\App\Http\Controllers\Student\CommentController::class, 'edit'])->middleware('throttle:30,1')->name('comments.edit');
        Route::post('comments/delete', [\App\Http\Controllers\Student\CommentController::class, 'delete'])->middleware('throttle:30,1')->name('comments.delete');

        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::get('notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
        Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read');
        Route::get('notifications/feed', [NotificationController::class, 'feed'])->middleware('throttle:120,1')->name('notifications.feed');

        Route::post('account/phone', [ProfileController::class, 'startPhone'])->middleware('throttle:10,1')->name('phone.start');
        Route::post('account/phone/verify', [ProfileController::class, 'verifyPhone'])->middleware('throttle:10,1')->name('phone.verify');
        Route::post('account/phone/resend', [ProfileController::class, 'resendPhone'])->middleware('throttle:5,1')->name('phone.resend');
        Route::post('account/email', [ProfileController::class, 'startEmail'])->middleware('throttle:10,1')->name('email.start');
        Route::post('account/email/verify', [ProfileController::class, 'verifyEmail'])->middleware('throttle:10,1')->name('email.verify');
        Route::post('account/email/resend', [ProfileController::class, 'resendEmail'])->middleware('throttle:5,1')->name('email.resend');
        Route::delete('account/email', [ProfileController::class, 'removeEmail'])->name('email.remove');
    });
});
// ------------------------------------------------------------ question bank
Route::get('/questions', [QuestionController::class, 'index'])
    ->middleware($staff('questions.manage', 'questions.delete', 'papers.generate'));

Route::middleware($staff('questions.manage'))->group(function () {
    Route::get('/questions/create', [QuestionController::class, 'create']);
    Route::post('/questions', [QuestionController::class, 'store']);
    Route::get('/questions/create-cq', [QuestionController::class, 'createCq']);
    Route::post('/questions/cq', [QuestionController::class, 'storeCq']);
    Route::get('/questions/create-sq', [QuestionController::class, 'createSq']);
    Route::post('/questions/sq', [QuestionController::class, 'storeSq']);
    Route::get('/questions/link-search', [QuestionController::class, 'linkSearch']);
    Route::get('/questions/{question}/edit', [QuestionController::class, 'edit']);
    Route::put('/questions/{question}', [QuestionController::class, 'update']);
    Route::post('/questions/{question}/unlink', [QuestionController::class, 'unlink']);
});

Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])
    ->middleware($staff('questions.delete'));

// ----------------------------------------------------------------- chapters
Route::get('/chapters', [ChapterController::class, 'index'])
    ->middleware($staff('chapters.manage', 'chapters.delete'));
Route::post('/chapters', [ChapterController::class, 'store'])
    ->middleware($staff('chapters.manage'));
Route::put('/chapters/{chapter}', [ChapterController::class, 'update'])
    ->middleware($staff('chapters.manage'));
Route::delete('/chapters/{chapter}', [ChapterController::class, 'destroy'])
    ->middleware($staff('chapters.delete'));

// ------------------------------------------------------------------- papers
Route::middleware($staff('papers.generate'))->group(function () {
    Route::get('/paper', [PaperController::class, 'index']);
    Route::get('/paper/preview', [PaperController::class, 'preview']);
    Route::post('/paper/confirm', [PaperController::class, 'confirm']);
});

Route::get('/history', [HistoryController::class, 'index'])
    ->middleware($staff('history.view'));

Route::middleware($staff('papers.generate', 'history.view'))->group(function () {
    Route::get('/papers/{paper}', [PaperController::class, 'show']);
    Route::get('/papers/{paper}/answers', [AnswerSheetController::class, 'show']);
    Route::post('/settings/fonts', [SettingsController::class, 'fonts']);
});

Route::middleware($staff('papers.download'))->group(function () {
    Route::get('/papers/{paper}/pdf', [PaperController::class, 'paperPdf']);
    Route::get('/papers/{paper}/docx', [PaperController::class, 'paperDocx']);
    Route::get('/papers/{paper}/answers/pdf', [AnswerSheetController::class, 'pdf']);
    Route::get('/papers/{paper}/answers/docx', [AnswerSheetController::class, 'docx']);
});

require __DIR__.'/pwa.php';
