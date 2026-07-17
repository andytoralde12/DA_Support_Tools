<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\dashboard\HomeController;
use App\Http\Controllers\dashboard\ImportablesLookUpController;
use App\Http\Controllers\dashboard\ProfileController;
use App\Http\Controllers\dashboard\SPSRFIController;
use App\Http\Controllers\permissionManagement\PermissionManagementController;
use App\Http\Controllers\roleManagement\RoleManagementController;
use App\Http\Controllers\userManagement\UserManagementController;
use Illuminate\Support\Facades\Route;
use App\Models\SpsRfiChange;

Route::get('/test-model', function () {
    try {
        DB::connection('sqlsrv_da')->getPdo();
        return "Connected!";
    } catch (\Exception $e) {
        return $e->getMessage();
    }
});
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

// Guest Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google-callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('dashboard.home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'index'])->name('dashboard.profile');

    Route::prefix('spsrfi')->middleware(['permission:sps_rfi'])->group(function () {
        Route::get('/', [SPSRFIController::class, 'index'])->name('sps.rfi.index');
        Route::post('/search', [SPSRFIController::class, 'search'])->name('sps.rfi.search');
        Route::post('/update', [SPSRFIController::class, 'update'])->name('sps.rfi.update');
    });

    Route::prefix('importables-lookup')->middleware(['permission:importables_lookup'])->group(function () {
        Route::get('/', [ImportablesLookUpController::class, 'index'])->name('dashboard.importables');
        Route::post('/generate-itemcode', [ImportablesLookUpController::class, 'generateItemCode'])->name('generate.itemcode');
        Route::post('/importables/store', [ImportablesLookUpController::class, 'store'])->name('importables.store');
        Route::put('/importables/{impcode}/{itemcode}', [ImportablesLookUpController::class, 'update'])->name('importables.update')->where('itemcode', '.*');
        Route::post('/importables/{impcode}/{itemcode}/replicate', [ImportablesLookUpController::class, 'replicate'])->name('importables.replicate')->where('itemcode', '.*');
        Route::post('/importables/indentor-lookup', [ImportablesLookUpController::class, 'indentorLookup'])->name('importables.indentor.lookup');
        Route::post('/importables/hide/{impcode}/{itemcode}', [ImportablesLookUpController::class, 'hide'])->name('importables.hide');
        Route::post('/importables/unhide/{impcode}/{itemcode}', [ImportablesLookUpController::class, 'unhide'])->name('importables.unhide');
        Route::delete('/importables/{impcode}/{itemcode}', [ImportablesLookUpController::class, 'destroy'])->name('importables.destroy');
    });

    Route::middleware(['role:sad|csl'])->group(function () {
        Route::prefix('user-management')->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])->name('users.index');
            Route::get('/search', [UserManagementController::class, 'search'])->name('users.search');
            Route::post('/', [UserManagementController::class, 'store'])->name('users.store');
            Route::put('{user}', [UserManagementController::class, 'update'])->name('users.update');
            Route::delete('{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
        });
    });

    Route::middleware(['role:sad'])->group(function () {
        Route::prefix('role-management')->group(function () {
            Route::get('/', [RoleManagementController::class, 'index'])->name('roles.index');
            Route::get('/search', [RoleManagementController::class, 'search'])->name('roles.search');
            Route::post('/', [RoleManagementController::class, 'store'])->name('roles.store');
            Route::put('{role}', [RoleManagementController::class, 'update'])->name('roles.update');
            Route::delete('{role}', [RoleManagementController::class, 'destroy'])->name('roles.destroy');
        });

        Route::prefix('permission-management')->group(function () {
            Route::get('/', [PermissionManagementController::class, 'index'])->name('permissions.index');
            Route::get('/search', [PermissionManagementController::class, 'search'])->name('permissions.search');
            Route::post('/', [PermissionManagementController::class, 'store'])->name('permissions.store');
            Route::put('{permission}', [PermissionManagementController::class, 'update'])->name('permissions.update');
            Route::delete('{permission}', [PermissionManagementController::class, 'destroy'])->name('permissions.destroy');
        });
    });
});
