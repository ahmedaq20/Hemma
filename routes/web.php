<?php

use App\Http\Requests\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('cycles', \App\Http\Controllers\CycleController::class);
    Route::resource('projects', \App\Http\Controllers\ProjectController::class);
    Route::resource('areas', \App\Http\Controllers\AreaController::class);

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
            return view('ctz.search', compact('personR'));
        } else {
            return view('ctz.search', ['personR' => null]);
        }
    })->name('ctz.result');
    // ---------------------------------------------------------------------

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
