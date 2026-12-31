
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\PerformanceController;
use App\Models\Client;
use App\Models\Campaign;
use App\Models\Content;
use App\Models\PerformanceMetric;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        $userId = auth()->id();

        $clientsCount = Client::where('user_id', $userId)->count();

        $activeCampaignsCount = Campaign::where('user_id', $userId)
            ->where('status', 'Active')
            ->count();

        $pendingReviewsCount = Content::where('user_id', $userId)
            ->where('approval_status', 'Pending Review')
            ->count();

        $publishedContentCount = Content::where('user_id', $userId)
            ->where('approval_status', 'Approved')
            ->whereDate('publish_date', '<=', now())
            ->count();

        $totalReach = PerformanceMetric::where('user_id', $userId)
            ->sum('reach');

        $recentContents = Content::with('client')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'clientsCount',
            'activeCampaignsCount',
            'pendingReviewsCount',
            'publishedContentCount',
            'totalReach',
            'recentContents'
        ));

    })->name('dashboard');

    Route::resource('clients', ClientController::class)->except(['show']);

    Route::resource('campaigns', CampaignController::class)->except(['show']);

    Route::resource('contents', ContentController::class)->except(['show']);

    Route::get('/approvals', [ContentController::class, 'approvals'])
        ->name('approvals.index');

    Route::resource('performance', PerformanceController::class)
        ->only(['index', 'create', 'store']);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

