<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\UserRegisterController;
use App\Http\Controllers\admin\PermissionController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\RolePermissionController;
use App\Http\Controllers\admin\AssignRoleController;
use App\Http\Controllers\admin\PolicyTermsController;
use App\Http\Controllers\admin\BannerImageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [AdminController::class, 'Login'])->middleware(["CustomAuthCheck"]);
Route::post('/login', [AdminController::class, 'Login'])->middleware(["CustomAuthCheck"]);
Route::group(['prefix' => 'admin'], function () {
    Route::middleware(['prefix' => 'AuthCheck'])->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('logout', [AdminController::class, 'Logout']);
        //******************************************Admin Profile*********************************************//
        Route::get('profile', [AdminController::class, 'adminProfile']);
        Route::post('profile-change-password', [AdminController::class, 'changePassword'])->name('users-change-password');
        Route::post('profile-change-profile-image', [AdminController::class, 'changeProfileImage'])->name('users-change-image');
        Route::post('update-info', [AdminController::class, 'updateInfo'])->name('admin.info.update');
        //******************************************User*********************************************//
        Route::get('users', [UserRegisterController::class, 'viewUser'])->name('view-user');
        Route::post('user-add', [UserRegisterController::class, 'addUser'])->name('user.add');
        Route::post('user-toggles-tatus', [UserRegisterController::class, 'toggleUserStatus'])->name('user.update.status');
        Route::get('user-view-detail/{id}', [UserRegisterController::class, 'viewDetail'])->name('user.view.detail');
        Route::get('user-edit', [UserRegisterController::class, 'editUser'])->name('edit.user.data');
        Route::post('user-update-data', [UserRegisterController::class, 'updateUserData'])->name('update.user.data');
        Route::get('user-search', [UserRegisterController::class, 'filter'])->name('user.search');
        Route::get('user-remove', [UserRegisterController::class, 'userRemove'])->name('user.remove');
        Route::post('forget-password', [UserRegisterController::class, 'submitForgetPasswordForm'])->name('forget.password.post'); 
        Route::get('reset-password/{token}/{email}', [UserRegisterController::class, 'showResetPasswordForm'])->name('reset.password.get');
        Route::post('reset-password', [UserRegisterController::class, 'submitResetPasswordForm'])->name('reset.password.post');


        //******************************************Policy & Terms & Contact*********************************************//
        Route::get('policy', [PolicyTermsController::class, 'viewPolicy'])->name('view-policy');
        Route::post('policy-add', [PolicyTermsController::class, 'addPolicy'])->name('policy.add');
        Route::get('policy-remove', [PolicyTermsController::class, 'policyRemove'])->name('policy.remove');
        Route::get('policy-edit', [PolicyTermsController::class, 'editPolicy'])->name('edit.policy.data');
        Route::post('policy-update-data', [PolicyTermsController::class, 'updatePolicyData'])->name('policy.update.data');
        Route::get('policy-search', [PolicyTermsController::class, 'filter'])->name('policy.search');
        Route::get('policy-view-detail/{id}', [PolicyTermsController::class, 'viewDetail'])->name('policy.view.detail');

        //******************************************Banner*********************************************//
        Route::get('banners', [BannerImageController::class, 'viewBanner'])->name('view-banner');
        Route::post('banner-add', [BannerImageController::class, 'addBanner'])->name('banner.add');
        Route::get('banner-remove', [BannerImageController::class, 'bannerRemove'])->name('banner.remove');
        Route::get('banner-search', [BannerImageController::class, 'bannerFilter'])->name('banner.search');
        Route::get('banner-update-view', [BannerImageController::class, 'bannerView'])->name('banner.view.update');
        Route::post('banner-update-data', [BannerImageController::class, 'UpdateBannerData'])->name('banner.update.data');

        //******************************************Permission*********************************************//
        Route::get('/permissions', [PermissionController::class,'permissionView'])->name('permission.view');
        Route::post('/permission/add', [PermissionController::class, 'addPermission'])->name('permission.add');
        Route::get('/permission/update/view', [PermissionController::class, 'permissionEditView'])->name('permission.edit');
        Route::post('/permission/update/data', [PermissionController::class, 'permissionUpdate'])->name('permission.update');
        Route::get('/permission/search', [PermissionController::class, 'filterPermission'])->name('permission.search');
        Route::get('/permission/remove', [PermissionController::class, 'permissionRemove'])->name('permission.remove');

        //******************************************Role*********************************************//
        Route::get('/roles', [RoleController::class,'rolesView'])->name('roles.view');
        Route::post('/roles/add', [RoleController::class, 'addroles'])->name('roles.add');
        Route::get('/roles/update/view', [RoleController::class, 'rolesEditView'])->name('roles.edit');
        Route::post('/roles/update/data', [RoleController::class, 'rolesUpdate'])->name('roles.update');
        Route::get('/role/remove', [RoleController::class, 'roleRemove'])->name('role.remove');
        Route::get('/role/search', [RoleController::class, 'filterRole'])->name('role.search');

        //******************************************Role Has Permission*********************************************//
        Route::get('/rolespermission', [RolePermissionController::class,'rolesPermissionView'])->name('roles.Permission.view');
        Route::get('/rolesp/update/view', [RolePermissionController::class, 'rolesPEditView'])->name('roles.p.edit');
        Route::post('/rolesp/update/data', [RolePermissionController::class, 'rolesPUpdate'])->name('roles.p.update');
        Route::get('/rolesp/search', [RolePermissionController::class, 'filterRolePermission'])->name('roles.p.search');
        //******************************************Assign Role*********************************************//
        Route::get('/assignrolesview', [AssignRoleController::class,'assignRolesView'])->name('assign.roles.view');
        Route::get('/assign/roles/update/view', [AssignRoleController::class, 'assignRolesEditView'])->name('assign.roles.update.view');
                Route::post('/assign/roles/update', [AssignRoleController::class, 'assignRolesUpdate'])->name('assign.roles.update');
        Route::get('/assignpermission/search', [AssignRoleController::class, 'filterAssignPermission'])->name('assign.permission.search');

    });
});