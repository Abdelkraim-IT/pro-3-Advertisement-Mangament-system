<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FollowController;

/*-
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/registerAdmin', [AuthController::class, 'registerAdmin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/loginAdmin', [AuthController::class, 'loginAdmin']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

#Route::middleware('auth:sanctum')->group(function () {
    #Route::post('/ads', [AdController::class, 'store']);
    #Route::get('/ads', [AdController::class, 'index']);
#});



Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink']);
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword']);



Route::middleware('auth:sanctum','blocked')->group(function () {
    Route::post('/storeAds', [AdController::class, 'storeAd']);
    Route::post('/updateAd/{uuid}', [AdController::class, 'updateAd']);
    Route::post('/deleteAd/{uuid}', [AdminController::class, 'deleteAd']);
    Route::post('/AddFavorite/{uuid}', [FavoriteController::class, 'addToFavorites']);
    Route::delete('/RemoveFromFavorites/{uuid}', [FavoriteController::class, 'removeFromFavorites']);
    Route::get('/favorites', [FavoriteController::class, 'listFavorites']);
    Route::post('/createReaction/{uuid}', [ReactionController::class, 'createReaction']);
    Route::post('/createComment/{uuid}', [CommentController::class, 'createComment']);
    Route::post('/storeComment/{uuid}', [CommentController::class, 'storeComment']);
    Route::get('/advertisements', [AdController::class, 'advertisements'])->middleware('cors.images');
    Route::get('/myAds', [AdController::class, 'myAds'])->middleware('cors.images');
    Route::get('/category', [CategoryController::class, 'category']);
    Route::get('/getNotifications', [CommentController::class, 'getNotifications']);
    Route::post('/reactToAd/{uuid}', [AdController::class, 'reactToAd']);
    Route::post('/rateAd/{uuid}', [AdController::class, 'rateAd']);
    Route::post('/paymentCreate', [PaymentController::class, 'createPayment']);
    Route::post('/paymentConfirm/{uuid}', [PaymentController::class, 'confirmPayment']);
    Route::get('/subscriptionDetails', [PaymentController::class, 'subscriptionDetails']);
    Route::get('/show/{uuid}', [AdController::class, 'show'])->middleware('track.visitors');
    Route::get('/Reports', [ReportController::class, 'Reports']);
    Route::get('/storeReport', [ReportController::class, 'storeReport']);
    Route::post('/follow/{uuid}', [FollowController::class, 'follow']);
    Route::post('/unfollow/{uuid}', [FollowController::class, 'unfollow']);
    Route::get('/following', [FollowController::class, 'following']);
    Route::get('/followers', [FollowController::class, 'followers']);
    Route::get('/followStats/{uuid}', [FollowController::class, 'followStats']);
    Route::get('/adStats/{uuid}', [AdminController::class, 'adStats']);

    Route::get('/getCommentsWithReplies/{uuid}', [CommentController::class, 'getCommentsWithReplies']);

});
Route::middleware(['auth:sanctum', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/stats', [AdminController::class, 'stats']);
    Route::post('/adsStatus/{uuid}', [AdminController::class, 'updateAdStatus']);
    Route::post('/deleteAds/{uuid}', [AdminController::class, 'deleteAds']);
    Route::post('/usersBlock/{uuid}', [AdminController::class, 'blockUser']);
    Route::get('/listUsers', [AdminController::class, 'listUsers']);
    Route::post('/storeCategory', [CategoryController::class, 'storeCategory']);
});

Route::post('/send-reset-code', [AuthController::class, 'sendResetCode']);
Route::post('/reset-password-code', [AuthController::class, 'resetPasswordWithCode']);
