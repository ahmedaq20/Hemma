<?php

use App\Http\Controllers\Web\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Web\AidHistoryController;
use App\Http\Controllers\Web\ActivityLogController;
use App\Http\Controllers\Web\AssignmentCheckController;
use App\Http\Controllers\Web\AreaController;
use App\Http\Controllers\Web\CycleController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\EducationReportController;
use App\Http\Controllers\Web\EmployeeController;
use App\Http\Controllers\Web\FamilyController;
use App\Http\Controllers\Web\InventoryLogController;
use App\Http\Controllers\Web\KitchenController;
use App\Http\Controllers\Web\KitchenOrderController;
use App\Http\Controllers\Web\KitchenReportController;
use App\Http\Controllers\Web\KitchenResourceController;
use App\Http\Controllers\Web\MessageController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\RoomController;
use App\Http\Controllers\Web\SectionController;
use App\Http\Controllers\Web\SchoolController;
use App\Http\Controllers\Web\StudentAttendanceController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\StudentTransferController;
use App\Http\Controllers\Web\PersonController;
use App\Http\Controllers\Web\PersonImportController;
use App\Http\Controllers\Web\PermissionController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\ProjectController;
use App\Http\Controllers\Web\ProjectAssignmentController;
use App\Http\Controllers\Web\ReliefReportController;
use App\Http\Controllers\Web\ReportCenterController;
use App\Http\Controllers\Web\SgazaLookupController;
use App\Http\Controllers\Web\RoleController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\HomepageController;
use App\Http\Controllers\Web\ZoneController;
use App\Models\AidHistory;
use App\Models\Area;
use App\Models\Family;
use App\Models\HomepageSection;
use App\Models\Kitchen;
use App\Models\KitchenOrder;
use App\Models\Message;
use App\Models\Person;
use App\Models\Project;
use App\Models\School;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $safeCount = static fn (string $table, callable $query): int => Schema::hasTable($table) ? (int) $query() : 0;

    $publicStats = [
        'beneficiaries'    => $safeCount('people', fn () => Person::query()->count()),
        'families'         => $safeCount('families', fn () => Family::query()->count()),
        'projects'         => $safeCount('projects', fn () => Project::query()->count()),
        'deliveries'       => $safeCount('aid_history', fn () => AidHistory::query()->count()),
        'students'         => $safeCount('students', fn () => Student::query()->count()),
        'schools'          => $safeCount('schools', fn () => School::query()->count()),
        'kitchens'         => $safeCount('kitchens', fn () => Kitchen::query()->count()),
        'delivered_orders' => $safeCount('orders', fn () => KitchenOrder::query()->where('status', 'delivered')->count()),
        'messages'         => $safeCount('messages', fn () => Message::query()->count()),
        'active_areas'     => $safeCount('areas', fn () => DB::table('areas')->count()),
    ];

    // Areas map data — real boundary polygons + per-area people/zone counts
    $areasMapData = [];
    if (Schema::hasTable('areas') && Schema::hasTable('zones')) {
        $areasMapData = Area::withCount('zones')
            ->orderBy('name')
            ->get()
            ->map(function (Area $area) {
                $peopleCount = (Schema::hasTable('people') && Schema::hasColumn('people', 'zone_id'))
                    ? (int) DB::table('people')
                        ->join('zones', 'people.zone_id', '=', 'zones.id')
                        ->where('zones.area_id', $area->id)
                        ->count()
                    : 0;

                return [
                    'id'                   => $area->id,
                    'name'                 => $area->name,
                    'boundary_coordinates' => $area->boundary_coordinates ?? [],
                    'center_lat'           => $area->center_lat,
                    'center_lng'           => $area->center_lng,
                    'zones_count'          => $area->zones_count,
                    'people_count'         => $peopleCount,
                ];
            })
            ->values()
            ->toArray();
    }

    // Homepage CMS sections (only if table exists)
    $homepageSections = Schema::hasTable('homepage_sections')
        ? HomepageSection::allForFrontend()
        : [];

    return view('welcome', compact('publicStats', 'areasMapData', 'homepageSections'));
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/summary', [NotificationController::class, 'summary'])->name('notifications.summary');
    Route::post('/notifications/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::prefix('homepage')->name('homepage.')->middleware('permission:manage-homepage')->group(function () {
        Route::get('/', [HomepageController::class, 'index'])->name('index');
        Route::get('{homepageSection}/edit', [HomepageController::class, 'edit'])->name('edit');
        Route::put('{homepageSection}', [HomepageController::class, 'update'])->name('update');
        Route::post('{homepageSection}/toggle', [HomepageController::class, 'toggleVisibility'])->name('toggle');
    });

    Route::prefix('reports')->name('reports.')->middleware('permission:view-reports-center')->group(function () {
        Route::get('/', [ReportCenterController::class, 'index'])->name('index');
        Route::get('/print', [ReportCenterController::class, 'print'])->name('print');
        Route::get('/export/summary', [ReportCenterController::class, 'exportSummary'])->name('export-summary');
        Route::get('/export/activities', [ReportCenterController::class, 'exportActivities'])->name('export-activities');
    });

    Route::prefix('messages')->name('messages.')->middleware('permission:view-messages')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('create', [MessageController::class, 'create'])->name('create');
        Route::get('unread-summary', [MessageController::class, 'unreadSummary'])->name('unread-summary');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('attachments/{attachment}', [MessageController::class, 'downloadAttachment'])->name('attachments.download');
        Route::get('{message}', [MessageController::class, 'show'])->name('show');
        Route::delete('{message}', [MessageController::class, 'destroy'])->name('destroy');
    });

    Route::resource('users', UserController::class)->except(['show'])->middleware('permission:manage-users');
    Route::prefix('access')->name('access.')->group(function () {
        Route::middleware('permission:manage-roles')->group(function () {
            Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
            Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
            Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
            Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        });

        Route::middleware('permission:manage-permissions')->group(function () {
            Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
            Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
            Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
            Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
        });
        Route::get('activity-logs/data', [ActivityLogController::class, 'data'])->name('activity-logs.data')->middleware('permission:view-activity-logs');
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index')->middleware('permission:view-activity-logs');
    });

    Route::prefix('relief')->name('relief.')->middleware('permission:view-relief')->group(function () {
        Route::get('reports', [ReliefReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export/projects', [ReliefReportController::class, 'exportProjects'])->name('reports.export-projects');
        Route::get('reports/print', [ReliefReportController::class, 'print'])->name('reports.print');
        Route::get('reports/projects/{project}', [ReliefReportController::class, 'project'])->name('reports.project');
        Route::get('sgaza-lookup', SgazaLookupController::class)->name('sgaza.lookup')->middleware('permission:lookup-sgaza');
        Route::get('assignment-check', AssignmentCheckController::class)->name('assignment-check');
        Route::post('assignment-check/deliver', [AssignmentCheckController::class, 'deliver'])->name('assignment-check.deliver')->middleware('permission:deliver-project-aid');
        Route::resource('areas', AreaController::class)->only(['index']);
        Route::resource('areas', AreaController::class)->except(['index', 'show'])->middleware('permission:manage-relief');
        Route::resource('zones', ZoneController::class)->only(['index']);
        Route::resource('zones', ZoneController::class)->except(['index', 'show'])->middleware('permission:manage-relief');
        Route::get('people/data', [PersonController::class, 'data'])->name('people.data');
        Route::get('people/import', [PersonImportController::class, 'create'])->name('people.import.create')->middleware('permission:manage-relief');
        Route::post('people/import/upload', [PersonImportController::class, 'upload'])->name('people.import.upload')->middleware('permission:manage-relief');
        Route::post('people/import/preview', [PersonImportController::class, 'preview'])->name('people.import.preview')->middleware('permission:manage-relief');
        Route::post('people/import', [PersonImportController::class, 'import'])->name('people.import.store')->middleware('permission:manage-relief');
        Route::get('people/import/errors/{reportToken}', [PersonImportController::class, 'downloadErrors'])->name('people.import.errors.download')->middleware('permission:manage-relief');
        Route::resource('people', PersonController::class)->only(['index']);
        Route::resource('people', PersonController::class)->except(['index', 'show'])->middleware('permission:manage-relief');
        Route::post('people/{person}/approve', [PersonController::class, 'approve'])->name('people.approve')->middleware('permission:manage-relief');
        Route::resource('families', FamilyController::class)->only(['index']);
        Route::resource('families', FamilyController::class)->except(['index', 'show'])->middleware('permission:manage-relief');
        Route::resource('cycles', CycleController::class)->only(['index']);
        Route::resource('cycles', CycleController::class)->except(['index', 'show'])->middleware('permission:manage-relief');
        Route::post('cycles/{cycle}/assign-person', [CycleController::class, 'assignPerson'])->name('cycles.assign-person')->middleware('permission:manage-relief');
        Route::get('projects/assignments/bulk', [ProjectAssignmentController::class, 'index'])->name('projects.assignments.index')->middleware('permission:manage-relief');
        Route::post('projects/assignments/bulk', [ProjectAssignmentController::class, 'store'])->name('projects.assignments.store')->middleware('permission:manage-relief');
        Route::delete('projects/assignments/bulk', [ProjectAssignmentController::class, 'destroy'])->name('projects.assignments.destroy')->middleware('permission:manage-relief');
        Route::post('projects/{project}/close', [ProjectController::class, 'close'])->name('projects.close');
        Route::resource('projects', ProjectController::class)->only(['index']);
        Route::resource('projects', ProjectController::class)->except(['index', 'show'])->middleware('permission:manage-relief');
        Route::post('projects/{project}/assign-person', [ProjectController::class, 'assignPerson'])->name('projects.assign-person')->middleware('permission:manage-relief');
        Route::resource('aid-history', AidHistoryController::class)->only(['index'])->parameters(['aid-history' => 'aidHistory']);
        Route::resource('aid-history', AidHistoryController::class)->except(['index', 'show'])->parameters(['aid-history' => 'aidHistory'])->middleware('permission:manage-relief');
    });

    Route::prefix('education')->name('education.')->middleware('permission:view-education')->group(function () {
        Route::get('sgaza-lookup', SgazaLookupController::class)->name('sgaza.lookup');

        Route::resource('schools', SchoolController::class)->only(['index']);
        Route::resource('schools', SchoolController::class)->except(['index', 'show'])->middleware('permission:manage-schools');

        Route::resource('rooms', RoomController::class)->only(['index']);
        Route::resource('rooms', RoomController::class)->except(['index', 'show'])->middleware('permission:manage-rooms');

        Route::resource('sections', SectionController::class)->only(['index']);
        Route::resource('sections', SectionController::class)->except(['index', 'show'])->middleware('permission:manage-rooms');

        Route::resource('students', StudentController::class)->only(['index']);
        Route::get('students/bulk/create', [StudentController::class, 'createBulk'])->name('students.bulk.create')->middleware('permission:manage-students');
        Route::post('students/bulk', [StudentController::class, 'storeBulk'])->name('students.bulk.store')->middleware('permission:manage-students');
        Route::resource('students', StudentController::class)->except(['index', 'show'])->middleware('permission:manage-students');
        Route::get('attendance', [StudentAttendanceController::class, 'index'])->name('attendance.index')->middleware('permission:manage-students');
        Route::post('attendance', [StudentAttendanceController::class, 'store'])->name('attendance.store')->middleware('permission:manage-students');
        Route::get('transfers', [StudentTransferController::class, 'index'])->name('transfers.index')->middleware('permission:manage-students');
        Route::post('transfers', [StudentTransferController::class, 'store'])->name('transfers.store')->middleware('permission:manage-students');

        Route::resource('employees', EmployeeController::class)->only(['index']);
        Route::resource('employees', EmployeeController::class)->except(['index', 'show'])->middleware('permission:manage-employees');
        Route::get('reports', [EducationReportController::class, 'index'])->name('reports.index')->middleware('permission:view-education-reports');
        Route::get('reports/print', [EducationReportController::class, 'print'])->name('reports.print')->middleware('permission:view-education-reports');
        Route::get('reports/export/attendance', [EducationReportController::class, 'exportAttendance'])->name('reports.export-attendance')->middleware('permission:view-education-reports');
        Route::get('reports/export/transfers', [EducationReportController::class, 'exportTransfers'])->name('reports.export-transfers')->middleware('permission:view-education-reports');
        Route::get('reports/export/density', [EducationReportController::class, 'exportDensity'])->name('reports.export-density')->middleware('permission:view-education-reports');
    });

    Route::prefix('kitchens')->name('kitchens.')->middleware('permission:view-kitchens')->group(function () {
        Route::get('/', [KitchenController::class, 'index'])->name('kitchens.index');
        Route::get('create', [KitchenController::class, 'create'])->name('kitchens.create')->middleware('permission:manage-kitchens');
        Route::post('/', [KitchenController::class, 'store'])->name('kitchens.store')->middleware('permission:manage-kitchens');
        Route::get('{kitchen}/edit', [KitchenController::class, 'edit'])->name('kitchens.edit')->middleware('permission:manage-kitchens');
        Route::put('{kitchen}', [KitchenController::class, 'update'])->name('kitchens.update')->middleware('permission:manage-kitchens');
        Route::delete('{kitchen}', [KitchenController::class, 'destroy'])->name('kitchens.destroy')->middleware('permission:manage-kitchens');

        Route::get('resources', [KitchenResourceController::class, 'index'])->name('resources.index');
        Route::get('resources/create', [KitchenResourceController::class, 'create'])->name('resources.create')->middleware('permission:manage-kitchen-resources');
        Route::post('resources', [KitchenResourceController::class, 'store'])->name('resources.store')->middleware('permission:manage-kitchen-resources');
        Route::get('resources/{resource}/edit', [KitchenResourceController::class, 'edit'])->name('resources.edit')->middleware('permission:manage-kitchen-resources');
        Route::put('resources/{resource}', [KitchenResourceController::class, 'update'])->name('resources.update')->middleware('permission:manage-kitchen-resources');
        Route::delete('resources/{resource}', [KitchenResourceController::class, 'destroy'])->name('resources.destroy')->middleware('permission:manage-kitchen-resources');

        Route::get('inventory-logs', [InventoryLogController::class, 'index'])->name('inventory-logs.index');
        Route::get('inventory-logs/create', [InventoryLogController::class, 'create'])->name('inventory-logs.create')->middleware('permission:manage-kitchen-inventory');
        Route::post('inventory-logs', [InventoryLogController::class, 'store'])->name('inventory-logs.store')->middleware('permission:manage-kitchen-inventory');
        Route::patch('inventory-logs/threshold', [InventoryLogController::class, 'updateThreshold'])->name('inventory-logs.threshold')->middleware('permission:manage-kitchen-inventory');

        Route::get('orders', [KitchenOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/create', [KitchenOrderController::class, 'create'])->name('orders.create')->middleware('permission:manage-kitchen-orders');
        Route::post('orders', [KitchenOrderController::class, 'store'])->name('orders.store')->middleware('permission:manage-kitchen-orders');
        Route::get('orders/{order}/edit', [KitchenOrderController::class, 'edit'])->name('orders.edit')->middleware('permission:manage-kitchen-orders');
        Route::put('orders/{order}', [KitchenOrderController::class, 'update'])->name('orders.update')->middleware('permission:manage-kitchen-orders');
        Route::patch('orders/{order}/status', [KitchenOrderController::class, 'updateStatus'])->name('orders.status')->middleware('permission:manage-kitchen-orders');
        Route::delete('orders/{order}', [KitchenOrderController::class, 'destroy'])->name('orders.destroy')->middleware('permission:manage-kitchen-orders');

        Route::get('reports', [KitchenReportController::class, 'index'])->name('reports.index')->middleware('permission:view-kitchens-reports');
        Route::get('reports/print', [KitchenReportController::class, 'print'])->name('reports.print')->middleware('permission:view-kitchens-reports');
        Route::get('reports/export/inventory', [KitchenReportController::class, 'exportInventory'])->name('reports.export-inventory')->middleware('permission:view-kitchens-reports');
        Route::get('reports/export/orders', [KitchenReportController::class, 'exportOrders'])->name('reports.export-orders')->middleware('permission:view-kitchens-reports');
        Route::get('reports/export/consumption', [KitchenReportController::class, 'exportConsumption'])->name('reports.export-consumption')->middleware('permission:view-kitchens-reports');
    });
});
