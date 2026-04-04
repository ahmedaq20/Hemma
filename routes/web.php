<?php

use App\Http\Controllers\SchoolController;
use App\Http\Requests\Http\Controllers\ProfileController;
use App\Models\Area;
use App\Models\Person;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/', function () {
//    return view('home');
    return redirect('login');
});
//Route::get('/donation', function () {
//    return view('donation');
//});

Route::middleware('auth')->group(function () {

    // Start New Routes
    Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.old');
    Route::get('api/all-areas', [\App\Http\Controllers\AreaController::class, 'getAreaJson'])->name('area.json');
    Route::get('api/all-persons', [\App\Http\Controllers\PersonController::class, 'getPersonsJson'])->name('person.json');

    Route::get('/get-wife-name/{id}', function ($id) {
        $wifeId = $id;
        $wife = DB::table('sgaza')->where('id', $wifeId)->first();
        if ($wife){
            $wifeName = $wife->fname . ' ' . $wife->sname . ' ' . $wife->gname . ' ' . $wife->lname;
        }

        return response()->json(['name' => $wife ? $wifeName : 'غير معروف']);
    });

    Route::get('/schools', [SchoolController::class, 'index'])->name('schools.index');
    Route::get('/schools/{id}', [SchoolController::class, 'show'])->name('schools.show');
    Route::get('/schools/{id}/employees', function ($id){
        $school = App\Models\School::findOrFail($id);
        return view('dashboard.edu.school.details.employees', [
            'school' => $school,
        ]);
    })->name('schools.show.employees');
    Route::get('/schools/{id}/rooms', function ($id){
        $school = App\Models\School::findOrFail($id);
        return view('dashboard.edu.school.details.rooms', [
            'school' => $school,
        ]);
    })->name('schools.show.rooms');

    Route::get('api/all-schools', [SchoolController::class, 'getSchoolsJson'])->name('school.json');
    Route::post('/schools/store', [SchoolController::class, 'store'])->name('schools.store');
    Route::delete('/schools/{id}', [SchoolController::class, 'destroy'])->name('schools.destroy');

    Route::post('/rooms/store', [\App\Http\Controllers\RoomController::class, 'store'])->name('rooms.store');
    Route::get('/create/multi/students/{roomId}', [\App\Http\Controllers\StudentController::class, 'multiCreate'])->name('students.multi.create');
    Route::post('/create/multi/students', [\App\Http\Controllers\StudentController::class, 'multiStore'])->name('students.multi.store');
    Route::get('/show/{id}/students', [\App\Http\Controllers\StudentController::class, 'showStudents'])->name('students.room.show');

    Route::get('/students', [\App\Http\Controllers\StudentController::class, 'index'])->name('students.index');
    Route::get('api/all-students', [\App\Http\Controllers\StudentController::class, 'getStudentsJson'])->name('students.json');
    Route::post('/students/store', [\App\Http\Controllers\StudentController::class, 'store'])->name('students.store');
    Route::delete('/students/{id}', [\App\Http\Controllers\StudentController::class, 'destroy'])->name('students.destroy');


    Route::get('/roles', [\App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles/store', [\App\Http\Controllers\RoleController::class, 'store'])->name('roles.store');


    Route::get('/resources', [\App\Http\Controllers\ResourceController::class, 'index'])->name('resources.index');
    Route::get('api/all-resources', [\App\Http\Controllers\ResourceController::class, 'getResourceJson'])->name('resources.json');
    Route::post('/resources/store', [\App\Http\Controllers\ResourceController::class, 'store'])->name('resources.store');
    Route::delete('/resources/{id}', [\App\Http\Controllers\ResourceController::class, 'destroy'])->name('resources.destroy');


    Route::get('/kitchens', [\App\Http\Controllers\KitchenController::class, 'index'])->name('kitchens.index');
    Route::get('api/all-kitchens', [\App\Http\Controllers\KitchenController::class, 'getKitchensJson'])->name('kitchens.json');
    Route::post('/kitchens/store', [\App\Http\Controllers\KitchenController::class, 'store'])->name('kitchens.store');
    Route::delete('/kitchens/{id}', [\App\Http\Controllers\KitchenController::class, 'destroy'])->name('kitchens.destroy');

    Route::get('/employees', [\App\Http\Controllers\EmployeeController::class, 'index'])->name('employees.index');
    Route::get('api/all-employees', [\App\Http\Controllers\EmployeeController::class, 'getEmployeesJson'])->name('employees.json');
    Route::post('/employees/store', [\App\Http\Controllers\EmployeeController::class, 'store'])->name('employees.store');
    Route::delete('/employees/{id}', [\App\Http\Controllers\EmployeeController::class, 'destroy'])->name('employees.destroy');


    Route::get('areas', [\App\Http\Controllers\AreaController::class, 'index'])
        ->name('areas.index');
    Route::get('areas/{id}', [\App\Http\Controllers\AreaController::class, 'show'])
        ->name('areas.show');
    Route::get('/areas/{id}/relief', [\App\Http\Controllers\AreaController::class, 'relief'])
        ->name('areas.show.relief');
    Route::get('/areas/{id}/relief/persons', [\App\Http\Controllers\AreaController::class, 'getAreaPersonsJson'])
        ->name('areas.show.relief.json');
    Route::get('/areas/{id}/edu', [\App\Http\Controllers\AreaController::class, 'edu'])
        ->name('areas.show.edu');
    Route::get('/areas/{id}/users', [\App\Http\Controllers\AreaController::class, 'users'])
        ->name('areas.show.users');

    Route::get('/zones', [\App\Http\Controllers\ZoneController::class, 'index'])
        ->name('zones.index');
    Route::post('/zones/store', [\App\Http\Controllers\ZoneController::class, 'store'])
        ->name('zones.store');



    Route::get('partners', [\App\Http\Controllers\PartnerController::class, 'index'])
        ->name('partners.index');
    Route::get('api/all-partners', [\App\Http\Controllers\PartnerController::class, 'getPartnerJson'])
        ->name('partners.json');

    // End New Routes


//    Route::get('dashboard.old', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.old');


    Route::resource('cycles', \App\Http\Controllers\CycleController::class);
    Route::resource('projects', \App\Http\Controllers\ProjectController::class);
//    Route::resource('areas', \App\Http\Controllers\AreaController::class);

    Route::resource('people', \App\Http\Controllers\PersonController::class);



    Route::resource('messages', \App\Http\Controllers\MessageController::class);
    Route::patch('messages/{message}/mark-as-read', [\App\Http\Controllers\MessageController::class, 'markAsRead'])->name('messages.markAsRead');
    Route::resource('members', \App\Http\Controllers\MemberController::class);

    Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('user.index');
    Route::get('api/all-users', [\App\Http\Controllers\UserController::class, 'getUsersJson'])->name('users.json');
    Route::post('users/store', [\App\Http\Controllers\UserController::class, 'store'])->name('user.store');
    Route::put('users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('user.update');
    Route::delete('users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('user.destroy');

//    Route::resource('roles', \App\Http\Controllers\RoleController::class);

    Route::get('person-to-project', [\App\Http\Controllers\PersonsToProjectController::class, 'index'])->name('ptp.index');
    Route::get('/get-projects/{cycle}', [\App\Http\Controllers\PersonsToProjectController::class, 'getProjects']);
    Route::get('/getBeneficiaries/{project}', [\App\Http\Controllers\PersonsToProjectController::class, 'getBeneficiaries']);
    Route::post('/store/ptp', [\App\Http\Controllers\PersonsToProjectController::class, 'store'])->name('ptp.store');


    Route::get('ptp/export/{id}', [\App\Http\Controllers\ProjectController::class, 'export'])->name('ptp.export');

    // ---------------------------------------------------------------------
    Route::get('ctz', function (){
        $personR = null;
        return view('ctz.search', compact('personR'));
    })->name('ctz.index');

    Route::get('ctz/result', function (\Illuminate\Http\Request $request){
        if (!$request->has('id_num')) {
            return redirect()->route('ctz.index');
        }

        $id = $request->input('id_num');

        $person = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$id]);

        if (!empty($person)) {
            $personR = $person[0];

            // Pre-fetch birth place
            $regResult = \Illuminate\Support\Facades\DB::table('reg')->where('id_reg', $personR->CI_BIRTH_CD)->first();
            $personR->birth_place = $regResult ? $regResult->name_reg : '--';

            // Pre-fetch residence
            $govResult = \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $personR->gov_id)->first();
            $personR->gov_name = $govResult ? $govResult->name_gov : '--';

            $relation = DB::table('sgaza as s')
                ->leftJoin('relations as r', 'r.CF_ID_RELATIVE', '=', 's.id')
                ->select(
                    's.*',
                    'r.CF_RELATIVE_CD as relation_mumber',
                )
                ->where('r.CF_ID_NUM', $personR->id)
                ->get();

            // Pre-fetch gov names for relations
            foreach ($relation as $r) {
                $govResult = \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $r->gov_id)->first();
                $r->gov_name = $govResult ? $govResult->name_gov : '--';
            }

            return view('ctz.search', compact('personR', 'relation'));
        } else {
            return view('ctz.search', [
                'personR' => null,
                'relation' => null,
            ]);
        }
    })->name('ctz.result');




    Route::post('ctz/result/json', function (\Illuminate\Http\Request $request){
        $id = $request->input('id_number');
        $person = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$id]);
        if (!empty($person)) {
            // Retrieve address details
            $address = \Illuminate\Support\Facades\DB::table('gov')
                    ->where('id_gov', $person[0]->gov_id)
                    ->value('name_gov') . " - " . $person[0]->live;

            // Add the address directly to the $person object
            $person[0]->address = $address;

            return response()->json($person);
        }
        return response()->json($person);
    })->name('ctz.result.json');


    // ---------------------------------------------------------------------

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::put('/users/{id}/status', [\App\Http\Controllers\PersonController::class, 'changeStatus']);

    Route::post('/import', [\App\Http\Controllers\PersonController::class, 'import'])->name('user.import');

});

require __DIR__.'/auth.php';

Route::middleware('auth')->get('create/permission', function () {
    if (!\Illuminate\Support\Facades\Auth::user()->hasRole('مدير النظام')) {
        abort(403);
    }

    $permissionName = request()->p;
    $guardName = 'web';

    if (!\Spatie\Permission\Models\Permission::where('name', $permissionName)->where('guard_name', $guardName)->exists()) {
        \Spatie\Permission\Models\Permission::create(['name' => $permissionName, 'guard_name' => $guardName]);
    }

    $role = \Spatie\Permission\Models\Role::findByName('مدير النظام', $guardName);
    $role->givePermissionTo($permissionName);

    return 'Permission assigned successfully!';
});

Route::middleware('auth')->get('search-json', function (){

    $people = Person::get(['id_number', 'f_name', 's_name', 'g_name', 'l_name'])
        ->map(function ($person) {
            return [
                'id_number' => $person->id_number,
                'name' => trim("{$person->f_name} {$person->s_name} {$person->g_name} {$person->l_name}")
            ];
        });
    return response()->json([
        'persons' => $people
    ]);
});
