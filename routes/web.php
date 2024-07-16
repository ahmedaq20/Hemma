<?php

use App\Http\Requests\Http\Controllers\ProfileController;
use App\Models\Area;
use App\Models\Person;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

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
    Route::resource('people', \App\Http\Controllers\PersonController::class);

    Route::get('users', [\App\Http\Controllers\UserController::class, 'create'])->name('user.create');
    Route::post('users', [\App\Http\Controllers\UserController::class, 'store'])->name('user.store');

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

        if (!empty($person)) {
            $personR = $person[0];
            return view('ctz.search', compact('personR'));
        } else {
            return view('ctz.search', ['personR' => null]);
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
});

require __DIR__.'/auth.php';


Route::get('d', function (){
    $users = [
        "لجنة منطقة مواصي القرارة",
        "لجنة منطقة شمال وسط المواصي",
        "لجنة منطقة وسط المواصي (ب)",
        "لجنة منطقة وسط المواصي (أ)",
        "لجنة منطقة جنوب وسط المواصي",
        "لجنة منطقة جنوب المواصي",
        "لجنة منطقة الحشاش والبركسات",
        "لجنة منطقة الظهيرات",
        "لجنة منطقة المنارة (ب)",
        "لجنة منطقة المنارة (أ)",
        "لجنة منطقة السلام",
        "لجنة منطقة قيزان النجار",
        "لجنة منطقة قيزان أبو رشوان",
        "لجنة منطقة جورة اللوت",
        "لجنة منطقة الشيخ ناصر (أ)",
        "لجنة منطقة وسط مدينة خانيونس (ب)",
        "لجنة منطقة بطن السمين",
        "لجنة منطقة جنوب مخيم خانيونس",
        "لجنة منطقة البراق الجنوبي",
        "لجنة منطقة جامعة الأقصى ومحيطها",
        "لجنة منطقة غرب مخيم مدينة خانيونس",
        "لجنة منطقة الصناعة والبراق الشمالي",
        "لجنة منطقة الأمل",
        "لجنة منطقة شمال مخيم مدينة خانيونس",
        "لجنة منطقة وسط مدينة خانيونس (أ)",
        "لجنة منطقة المحطة",
        "لجنة منطقة الكتيبة",
        "لجنة منطقة أصداء",
        "لجنة منطقة السطر",
        "لجنة منطقة مدينة حمد",
        "لجنة منطقة غرب القرارة",
        "لجنة منطقة الأحواض"
    ];

    $transliterationMap = [
        'ا' => 'a', 'أ' => 'a', 'ب' => 'b', 'ت' => 't', 'ث' => 'th', 'ج' => 'j', 'ح' => 'h',
        'خ' => 'kh', 'د' => 'd', 'ذ' => 'dh', 'ر' => 'r', 'ز' => 'z', 'س' => 's', 'ش' => 'sh',
        'ص' => 's', 'ض' => 'd', 'ط' => 't', 'ظ' => 'z', 'ع' => 'a', 'غ' => 'gh', 'ف' => 'f',
        'ق' => 'q', 'ك' => 'k', 'ل' => 'l', 'م' => 'm', 'ن' => 'n', 'ه' => 'h', 'و' => 'w',
        'ي' => 'y', 'ى' => 'a', 'ة' => 'h', 'ء' => 'a', 'ئ' => 'a', 'ؤ' => 'a', 'إ' => 'a'
    ];





    foreach ($users as $user){

        $areas = Area::all();

       foreach ( $areas as $area){
           if (\Illuminate\Support\Str::contains($user, $area->name)) {
               $area_id = $area->id;
           }
       }


//        $containsA = strpos($user, '(أ)') !== false;
//        $containsB = strpos($user, '(ب)') !== false;
//
//        $words = explode(' ', $user);
//
//        $transliteratedFirstChars = array_map(function($word) use ($transliterationMap) {
//            // Check if the word starts with "ال" followed by a letter
//            if (mb_substr($word, 0, 2) === 'ال') {
//                $secondChar = mb_substr($word, 2, 1); // Get the following character
//                return $transliterationMap[$secondChar] ?? ''; // Transliterate or return empty if not found
//            } else {
//                $firstChar = mb_substr($word, 0, 1); // Get the first character
//                return $transliterationMap[$firstChar] ?? ''; // Transliterate or return empty if not found
//            }
//        }, $words);
//
//        $username = implode('', $transliteratedFirstChars);
//
//        $username = strtolower($username);
//
//        if ($containsA) {
//            $username .= '_a';
//        } elseif ($containsB) {
//            $username .= '_b';
//        }
//        $faker = \Faker\Factory::create();
//        $username = $username . '_' . $faker->unique()->numberBetween(1, 1000);
//
//        echo $user . " => " . $username . "<br/>";
    }
});

