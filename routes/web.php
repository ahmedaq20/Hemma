<?php

use App\Http\Requests\Http\Controllers\ProfileController;
use App\Models\Area;
use App\Models\Person;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/', function () {
    return view('home');
});
Route::get('/donation', function () {
    return view('donation');
});

Route::middleware('auth')->group(function () {

    Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('cycles', \App\Http\Controllers\CycleController::class);
    Route::resource('projects', \App\Http\Controllers\ProjectController::class);
    Route::resource('areas', \App\Http\Controllers\AreaController::class);
    Route::resource('people', \App\Http\Controllers\PersonController::class);
    Route::resource('messages', \App\Http\Controllers\MessageController::class);
    Route::patch('messages/{message}/mark-as-read', [\App\Http\Controllers\MessageController::class, 'markAsRead'])->name('messages.markAsRead');
    Route::resource('members', \App\Http\Controllers\MemberController::class);

    Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('user.index');
    Route::post('users', [\App\Http\Controllers\UserController::class, 'store'])->name('user.store');
    Route::put('users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('user.update');
    Route::delete('users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('user.destroy');

    Route::resource('roles', \App\Http\Controllers\RoleController::class);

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

        $relation = DB::table('sgaza as s')
            ->leftJoin('relations as r', 'r.CF_ID_RELATIVE', '=', 's.id')
            ->select(
                's.*',
                'r.CF_RELATIVE_CD as relation_mumber',
            )
            ->where('r.CF_ID_NUM', $person[0]->id)
            ->get();


        if (!empty($person)) {
            $personR = $person[0];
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

//Route::get('create/permission', function (){
//    return null;
//
//    $permissionName = 'data-check';
//    $guardName = 'web';
//
//    // Check if the permission exists, if not, create it
//    if (!\Spatie\Permission\Models\Permission::where('name', $permissionName)->where('guard_name', $guardName)->exists()) {
//        \Spatie\Permission\Models\Permission::create(['name' => $permissionName, 'guard_name' => $guardName]);
//    }
//
//    // Find the role by name
//    $role = \Spatie\Permission\Models\Role::findByName('مدير النظام', $guardName);
//
//    // Give the permission to the role
//    $role->givePermissionTo($permissionName);
//
//    return 'Permission assigned successfully!';
//});
