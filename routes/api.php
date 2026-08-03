<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, ForgotPasswordController, ProfileController,
    WalletController, TransactionController, BlockController,
    SubscriptionController, SubscriptionHistoryController,
    ChatController, LeaderboardController, AnalyticsController,
    ExerciseController, WorkoutController, ProgramController,
    TrainingSessionController, MealController, NutritionalIngredientController,
    HealthInfoController, NotificationController, PlanMealController,
    PlayerController, CoachController, AttendanceController,RatingController,
    PrivateCoachController,AdminController, AnnouncementController
};

Route::post('/register',       [AuthController::class,          'register']);
Route::post('/login',          [AuthController::class,          'login']);
Route::post('/forgot-password',[ForgotPasswordController::class,'forgotPassword']);
Route::post('/reset-password', [ForgotPasswordController::class,'resetPassword']);


Route::middleware('auth:sanctum')->group(function () {

    Route::get ('/me',     [AuthController::class,'me']);
    Route::post('/logout', [AuthController::class,'logout']);


    Route::get ('/profile',          [ProfileController::class,'show']);
    Route::put ('/profile/update',   [ProfileController::class,'updateProfile']);
    Route::post('/profile/photo',    [ProfileController::class,'uploadPhoto']);
    Route::post('/profile/password', [ProfileController::class,'changePassword']);



    Route::get ('/wallet/balance',   [WalletController::class,'balance']);
    Route::post('/wallet/deposit',   [WalletController::class,'deposit']);
    Route::post('/wallet/withdraw',  [WalletController::class,'withdraw']);
    Route::post('/wallet/transfer',  [WalletController::class,'transfer'])->middleware('check.balance');
    Route::post('/wallet/pay',       [WalletController::class,'pay'])->middleware('check.balance');
    Route::get ('/transactions/history',[TransactionController::class,'index']);


    Route::post('/users/block',          [BlockController::class,'block']);
    Route::post('/users/unblock',        [BlockController::class,'unblock']);
    Route::get ('/users/blocked-list',   [BlockController::class,'blockedList']);
    Route::get ('/users/{user}/is-blocked',[BlockController::class,'isBlocked']);

    Route::post('/coaches/{coach}/rate',        [RatingController::class,'rateCoach']);
    Route::get ('/coaches/{coach}/ratings',     [RatingController::class,'getCoachRatings']);
    Route::get ('/coaches/{coach}/my-rating',   [RatingController::class,'getMyRating']);
    Route::post('/workout-plans/{planId}/rate', [RatingController::class,'rateWorkoutPlan']);

    Route::get ('/subscriptions/my',             [SubscriptionController::class,'mySubscriptions']);
    Route::get ('/subscriptions/coach',          [SubscriptionController::class,'coachSubscriptions']);
    Route::get ('/subscriptions/history/my',     [SubscriptionHistoryController::class,'myHistory']);
    Route::get ('/subscriptions/history/coach',  [SubscriptionHistoryController::class,'coachHistory']);
    Route::post  ('/subscriptions',                       [SubscriptionController::class,'subscribe']);
    Route::put   ('/subscriptions/{subscription}/state',  [SubscriptionController::class,'updateState']);
    Route::delete('/subscriptions/{subscription}',        [SubscriptionController::class,'cancel']);
    Route::get   ('/subscriptions/{subscription}/history',[SubscriptionHistoryController::class,'index']);


    Route::get   ('/chats',                [ChatController::class,'getMyTalks']);
    Route::post  ('/chats/{user}',         [ChatController::class,'createTalk']);
    Route::get   ('/chats/{talk}/messages',[ChatController::class,'getMessages']);
    Route::post  ('/messages',             [ChatController::class,'sendMessage']);
    Route::delete('/messages/{message}',   [ChatController::class,'deleteMessage']);


    Route::get('/leaderboard/daily',   [LeaderboardController::class,'daily']);
    Route::get('/leaderboard/weekly',  [LeaderboardController::class,'weekly']);
    Route::get('/leaderboard/monthly', [LeaderboardController::class,'monthly']);
    Route::get('/leaderboard/yearly',  [LeaderboardController::class,'yearly']);
    Route::get('/leaderboard/my-rank', [LeaderboardController::class,'myRank']);


    Route::get('/analytics/player',[AnalyticsController::class,'playerStats']);
    Route::get('/analytics/coach', [AnalyticsController::class,'coachStats']);


    Route::get   ('/exercises',            [ExerciseController::class,'index']);
    Route::post  ('/exercises',            [ExerciseController::class,'store']);
    Route::get   ('/exercises/{exercise}', [ExerciseController::class,'show']);
    Route::put   ('/exercises/{exercise}', [ExerciseController::class,'update']);
    Route::delete('/exercises/{exercise}', [ExerciseController::class,'destroy']);


    Route::get   ('/workouts',                       [WorkoutController::class,'index']);
    Route::post  ('/workouts',                       [WorkoutController::class,'store']);
    Route::get   ('/workouts/{workout}',             [WorkoutController::class,'show']);
    Route::put   ('/workouts/{workout}',             [WorkoutController::class,'update']);
    Route::delete('/workouts/{workout}',             [WorkoutController::class,'destroy']);
    Route::post  ('/workouts/{workout}/exercises',   [WorkoutController::class,'addExercise']);
    Route::delete('/workouts/{workout}/exercises',   [WorkoutController::class,'removeExercise']);


    Route::get   ('/programs',                   [ProgramController::class,'index']);
    Route::post  ('/programs',                   [ProgramController::class,'store']);
    Route::get   ('/programs/{program}',         [ProgramController::class,'show']);
    Route::put   ('/programs/{program}',         [ProgramController::class,'update']);
    Route::delete('/programs/{program}',         [ProgramController::class,'destroy']);
    Route::post  ('/programs/{program}/workouts',[ProgramController::class,'addWorkout']);


    Route::get   ('/sessions',                [TrainingSessionController::class,'index']);
    Route::post  ('/sessions',                [TrainingSessionController::class,'store']);
    Route::get   ('/sessions/coach/my',       [TrainingSessionController::class,'myCoachSessions']);
    Route::get   ('/sessions/{session}',      [TrainingSessionController::class,'show']);
    Route::put   ('/sessions/{session}',      [TrainingSessionController::class,'update']);
    Route::delete('/sessions/{session}',      [TrainingSessionController::class,'destroy']);
    Route::post  ('/sessions/{session}/join', [TrainingSessionController::class,'join']);


    Route::get   ('/meals',        [MealController::class,'index']);
    Route::post  ('/meals',        [MealController::class,'store']);
    Route::get   ('/meals/{meal}', [MealController::class,'show']);
    Route::put   ('/meals/{meal}', [MealController::class,'update']);
    Route::delete('/meals/{meal}', [MealController::class,'destroy']);


    Route::get   ('/ingredients',              [NutritionalIngredientController::class,'index']);
    Route::post  ('/ingredients',              [NutritionalIngredientController::class,'store']);
    Route::get   ('/ingredients/{ingredient}', [NutritionalIngredientController::class,'show']);
    Route::put   ('/ingredients/{ingredient}', [NutritionalIngredientController::class,'update']);
    Route::delete('/ingredients/{ingredient}', [NutritionalIngredientController::class,'destroy']);


    Route::get   ('/plan-meals/my',                [PlanMealController::class,'myPlan']);
    Route::get   ('/plan-meals/player/{playerId}', [PlanMealController::class,'playerPlan']);
    Route::post  ('/plan-meals',                   [PlanMealController::class,'store']);
    Route::put   ('/plan-meals/{planMeal}',        [PlanMealController::class,'update']);
    Route::delete('/plan-meals/{planMeal}',        [PlanMealController::class,'destroy']);


    Route::get   ('/health-info',              [HealthInfoController::class,'index']);
    Route::post  ('/health-info',              [HealthInfoController::class,'store']);
    Route::get   ('/health-info/latest',       [HealthInfoController::class,'latest']);
    Route::delete('/health-info/{healthInfo}', [HealthInfoController::class,'destroy']);


    Route::get   ('/notifications',                    [NotificationController::class,'index']);
    Route::get   ('/notifications/unread-count',       [NotificationController::class,'unreadCount']);
    Route::put   ('/notifications/read-all',           [NotificationController::class,'markAllAsRead']);
    Route::put   ('/notifications/{notification}/read',[NotificationController::class,'markAsRead']);
    Route::delete('/notifications/{notification}',     [NotificationController::class,'destroy']);


    Route::get('/players',                [PlayerController::class,'index']);
    Route::get('/players/coach/my',       [PlayerController::class,'myPlayers']);
    Route::get('/players/{user}',         [PlayerController::class,'show']);
    Route::get('/players/{user}/progress',[PlayerController::class,'progress']);


    Route::get('/coaches',        [CoachController::class,'index']);
    Route::get('/coaches/search', [CoachController::class,'search']);
    Route::get('/coaches/{user}', [CoachController::class,'show']);


    Route::post('/attendance',                    [AttendanceController::class,'store']);
    Route::get ('/attendance/my',                 [AttendanceController::class,'myAttendance']);
    Route::get ('/attendance/session/{session}',  [AttendanceController::class,'sessionAttendance']);

    Route::get   ('/private-coach/my',             [PrivateCoachController::class,'myCoach']);
    Route::get   ('/private-coach/players',        [PrivateCoachController::class,'myPlayers']);
    Route::post  ('/private-coach',                [PrivateCoachController::class,'store']);
    Route::delete('/private-coach/{privateCoach}', [PrivateCoachController::class,'destroy']);

    Route::get   ('/announcements',                       [AnnouncementController::class,'index']);
    Route::post  ('/announcements/hide',                  [AnnouncementController::class,'hide']);
    Route::delete('/announcements/{announcementId}/show', [AnnouncementController::class,'show']);

    Route::middleware('admin')->group(function () {
        Route::get   ('/admin/dashboard',                    [AdminController::class,    'index']);
        Route::get   ('/admin/users',                        [AdminController::class,    'users']);
        Route::post  ('/admin/users/{user}/ban',             [AdminController::class,    'banUser']);
        Route::post  ('/admin/users/{user}/unban',           [AdminController::class,    'unbanUser']);
        Route::get   ('/admin/announcements',                [AdminController::class,    'announcements']);
        Route::post  ('/admin/announcements',                [AdminController::class,    'storeAnnouncement']);
        Route::delete('/admin/announcements/{announcement}', [AdminController::class,    'destroyAnnouncement']);
        Route::get   ('/admin/analytics',                    [AnalyticsController::class,'adminStats']);
    });

});
