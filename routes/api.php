<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\HealthCheckController;
use App\Http\Controllers\Api\V1\StatsController;
use App\Http\Controllers\Api\V1\Education\EmployeeController as EducationEmployeeController;
use App\Http\Controllers\Api\V1\Education\RoomController as EducationRoomController;
use App\Http\Controllers\Api\V1\Education\SectionController as EducationSectionController;
use App\Http\Controllers\Api\V1\Education\SchoolController as EducationSchoolController;
use App\Http\Controllers\Api\V1\Education\StudentController as EducationStudentController;
use App\Http\Controllers\Api\V1\Education\AttendanceController as EducationAttendanceController;
use App\Http\Controllers\Api\V1\Education\TransferController as EducationTransferController;
use App\Http\Controllers\Api\V1\Kitchens\InventoryLogController as KitchenInventoryLogController;
use App\Http\Controllers\Api\V1\Kitchens\KitchenController as KitchenKitchenController;
use App\Http\Controllers\Api\V1\Kitchens\OrderController as KitchenOrderController;
use App\Http\Controllers\Api\V1\Kitchens\ResourceController as KitchenResourceController;
use App\Http\Controllers\Api\V1\Relief\AidHistoryController;
use App\Http\Controllers\Api\V1\Relief\AreaController;
use App\Http\Controllers\Api\V1\Relief\CycleController;
use App\Http\Controllers\Api\V1\Relief\FamilyController;
use App\Http\Controllers\Api\V1\Relief\PersonController;
use App\Http\Controllers\Api\V1\Relief\ProjectController;
use App\Http\Controllers\Api\V1\Relief\ZoneController;
use App\Http\Controllers\Api\V1\Users\RoleController;
use App\Http\Controllers\Api\V1\Users\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Public health-check — no authentication required
    Route::get('health', HealthCheckController::class)->name('health');

    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
        Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);
    });

    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        // Permission-scoped dashboard statistics (served from cache)
        Route::get('stats', StatsController::class)->name('stats');

        Route::apiResource('users', UserController::class)->only(['index', 'store', 'show', 'update'])->middleware('permission:manage-users');
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:manage-roles');
        Route::post('roles/assign', [RoleController::class, 'assign'])->name('roles.assign')->middleware('permission:manage-roles');

        Route::prefix('relief')->name('relief.')->middleware('permission:view-relief')->group(function () {
            Route::get('areas', [AreaController::class, 'index'])->name('areas.index');
            Route::get('zones', [ZoneController::class, 'index'])->name('zones.index');
            Route::get('people', [PersonController::class, 'index'])->name('people.index');
            Route::post('people', [PersonController::class, 'store'])->name('people.store')->middleware('permission:manage-relief');
            Route::get('people/{person}', [PersonController::class, 'show'])->name('people.show');
            Route::put('people/{person}', [PersonController::class, 'update'])->name('people.update')->middleware('permission:manage-relief');
            Route::post('people/{person}/approve', [PersonController::class, 'approve'])->name('people.approve')->middleware('permission:manage-relief');
            Route::post('families', [FamilyController::class, 'store'])->name('families.store')->middleware('permission:manage-relief');
            Route::post('cycles', [CycleController::class, 'store'])->name('cycles.store')->middleware('permission:manage-relief');
            Route::post('cycles/{cycle}/assign-person', [CycleController::class, 'assignPerson'])->name('cycles.assign-person')->middleware('permission:manage-relief');
            Route::post('projects', [ProjectController::class, 'store'])->name('projects.store')->middleware('permission:manage-relief');
            Route::post('projects/{project}/assign-person', [ProjectController::class, 'assignPerson'])->name('projects.assign-person')->middleware('permission:manage-relief');
            Route::get('projects/{project}/assignment-preview', [ProjectController::class, 'previewAssignments'])->name('projects.assignment-preview')->middleware('permission:manage-relief');
            Route::post('projects/{project}/assign-beneficiaries', [ProjectController::class, 'assignBeneficiaries'])->name('projects.assign-beneficiaries')->middleware('permission:manage-relief');
            Route::delete('projects/{project}/beneficiaries', [ProjectController::class, 'removeBeneficiaries'])->name('projects.beneficiaries.destroy')->middleware('permission:manage-relief');
            Route::post('aid-history', [AidHistoryController::class, 'store'])->name('aid-history.store')->middleware('permission:deliver-project-aid|manage-relief');
        });

        Route::prefix('education')->name('education.')->middleware('permission:view-education')->group(function () {
            Route::apiResource('schools', EducationSchoolController::class)->only(['index', 'show']);
            Route::apiResource('schools', EducationSchoolController::class)->except(['index', 'show'])->middleware('permission:manage-schools');

            Route::apiResource('rooms', EducationRoomController::class)->only(['index', 'show']);
            Route::apiResource('rooms', EducationRoomController::class)->except(['index', 'show'])->middleware('permission:manage-rooms');

            Route::apiResource('sections', EducationSectionController::class)->only(['index', 'show']);
            Route::apiResource('sections', EducationSectionController::class)->except(['index', 'show'])->middleware('permission:manage-rooms');

            Route::apiResource('students', EducationStudentController::class)->only(['index', 'show']);
            Route::apiResource('students', EducationStudentController::class)->except(['index', 'show'])->middleware('permission:manage-students');
            Route::get('attendance', [EducationAttendanceController::class, 'index'])->name('attendance.index');
            Route::post('attendance', [EducationAttendanceController::class, 'store'])->name('attendance.store')->middleware('permission:manage-students');
            Route::get('transfers', [EducationTransferController::class, 'index'])->name('transfers.index');
            Route::post('transfers', [EducationTransferController::class, 'store'])->name('transfers.store')->middleware('permission:manage-students');

            Route::apiResource('employees', EducationEmployeeController::class)->only(['index', 'show']);
            Route::apiResource('employees', EducationEmployeeController::class)->except(['index', 'show'])->middleware('permission:manage-employees');
        });

        Route::prefix('kitchens')->name('kitchens.')->middleware('permission:view-kitchens')->group(function () {
            Route::get('/', [KitchenKitchenController::class, 'index'])->name('index');
            Route::post('/', [KitchenKitchenController::class, 'store'])->name('store')->middleware('permission:manage-kitchens');

            Route::get('resources/list', [KitchenResourceController::class, 'index'])->name('resources.index');
            Route::post('resources/list', [KitchenResourceController::class, 'store'])->name('resources.store')->middleware('permission:manage-kitchen-resources');
            Route::get('resources/list/{resource}', [KitchenResourceController::class, 'show'])->name('resources.show');
            Route::put('resources/list/{resource}', [KitchenResourceController::class, 'update'])->name('resources.update')->middleware('permission:manage-kitchen-resources');
            Route::delete('resources/list/{resource}', [KitchenResourceController::class, 'destroy'])->name('resources.destroy')->middleware('permission:manage-kitchen-resources');

            Route::get('inventory-logs', [KitchenInventoryLogController::class, 'index'])->name('inventory-logs.index');
            Route::post('inventory-logs', [KitchenInventoryLogController::class, 'store'])->name('inventory-logs.store')->middleware('permission:manage-kitchen-inventory');

            Route::get('orders', [KitchenOrderController::class, 'index'])->name('orders.index');
            Route::post('orders', [KitchenOrderController::class, 'store'])->name('orders.store')->middleware('permission:manage-kitchen-orders');
            Route::get('orders/{order}', [KitchenOrderController::class, 'show'])->name('orders.show');
            Route::put('orders/{order}', [KitchenOrderController::class, 'update'])->name('orders.update')->middleware('permission:manage-kitchen-orders');
            Route::patch('orders/{order}/status', [KitchenOrderController::class, 'updateStatus'])->name('orders.status')->middleware('permission:manage-kitchen-orders');
            Route::delete('orders/{order}', [KitchenOrderController::class, 'destroy'])->name('orders.destroy')->middleware('permission:manage-kitchen-orders');

            Route::get('{kitchen}', [KitchenKitchenController::class, 'show'])->name('show');
            Route::put('{kitchen}', [KitchenKitchenController::class, 'update'])->name('update')->middleware('permission:manage-kitchens');
            Route::delete('{kitchen}', [KitchenKitchenController::class, 'destroy'])->name('destroy')->middleware('permission:manage-kitchens');
        });
    });
});
