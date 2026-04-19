<?php

namespace App\Http\Controllers;

use App\Exports\FailedRowsExport;
use App\Imports\PersonsImport;
use App\Models\Area;
use App\Models\Person;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\PersonRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class PersonController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        if (Auth::user()->hasRole('مدير النظام')){
            $people = Person::with('area:id,name')->orderBy('created_at', 'desc')->paginate(50);
            $numberOfAcceptPersons = Person::where('status', 'approved')->count();
            $numberOfPatients = Person::whereNot('health_status', 'good')->count();
            $notComplete = Person::where(function ($query) {
                    $query->where('social_status', 'married')
                        ->whereNull('wife_id_number');
                })
                ->orWhereNull('phone')
                ->orWhereNull('social_status')
                ->count();
        }else{
            $userArea = Auth::user()->area_id;
            $people = Person::with('area:id,name')->where('area_id', Auth::user()->area_id)->orderBy('created_at', 'desc')->paginate(50);
            $numberOfAcceptPersons = Person::where('status', 'approved')
                ->where('area_id', $userArea)
                ->count();
            $numberOfPatients = Person::whereNot('health_status', 'good')
                ->where('area_id', $userArea)
                ->count();
            $notComplete = Person::where('area_id', $userArea)
                ->where(function ($query) {
                    $query->where('social_status', 'married')
                        ->whereNull('wife_id_number');
                })
                ->orWhere(function ($query) use ($userArea) {
                    $query->where('area_id', $userArea)
                        ->whereNull('phone');
                })
                ->orWhere(function ($query) use ($userArea) {
                    $query->where('area_id', $userArea)
                        ->whereNull('social_status');
                })
                ->count();
        }

        return view('dashboard.person.index', [
            'people'               => $people,
            'numberOfAcceptPersons'=> $numberOfAcceptPersons,
            'numberOfPatients'     => $numberOfPatients,
            'notComplete'          => $notComplete,
            'areas'                => Area::all(),
        ]);
    }

    public function getPersonsJson(): JsonResponse
    {
        if (Auth::user()->hasRole('مدير النظام')){
            $people = Person::with('area:id,name')->get();
        }else{
            $people = Person::with('area:id,name')->where('area_id', Auth::user()->area_id)->get();
        }
        return response()->json($people);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $person = new Person();
        $areas = Area::all();

        return view('dashboard.person.create', compact('person', 'areas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {

        $person = $request->validate([
            'id_number' => 'required|numeric|unique:people,id_number',
            'family_number' => 'required',
            'number_of_children_0_2' => 'required|numeric',
            'number_of_children_2_6' => 'required|numeric',
            'number_of_children_6_18' => 'required|numeric',
            'older_number' => 'required|numeric',
            'social_status' => 'required',
            'health_status' => 'required',
            'phone' => 'numeric|unique:people,phone',
            'phone2' => 'nullable',
            'area_id' => 'required|exists:areas,id',
            'wife_id_number' => 'nullable|string',
            'wife_id_number2' => 'nullable|string',
            'wife_id_number3' => 'nullable|string',
            'wife_id_number4' => 'nullable|string',
            'male_number' => 'required|nullable|numeric',
            'female_number' => 'required|nullable|numeric',
            'zone_id' => 'nullable|integer|exists:zones,id',
            'damage_type' => 'required|in:partial,total'
        ]);

        $idNumber = $request->input('id_number');
        $exists = Person::where(function($query) use ($idNumber) {
            $query->where('wife_id_number', $idNumber)
                ->orWhere('wife_id_number2', $idNumber)
                ->orWhere('wife_id_number3', $idNumber)
                ->orWhere('wife_id_number4', $idNumber);
        })->exists();

        if ($exists) {
            Session::flash('reload_js', true);
            return Redirect::back()
                ->with('error', 'رقم الهوية هذا مضاف كزوجة لمستفيد مسجل لدينا');
        }

        if ($request->social_status == 'married' && $request->wife_id_number == null){
            Session::flash('reload_js', true);
            return Redirect::back()
                ->with('error', 'ادخل رقم هوية الزوجة');
        }

        $person = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$request->id_number]);
        if (empty($person)){
            Session::flash('reload_js', true);
            return Redirect::back()
                ->with('error', 'رقم الهوية المدخل غير صحيح');
        }

        if ($request->wife_id_number != null){
            $wife = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$request->wife_id_number]);
            if (empty($wife)){
                Session::flash('reload_js', true);
                return Redirect::back()
                    ->with('error', 'رقم هوية الزوجة المدخل غير صحيح');
            }
        }

        $address = \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $person[0]->gov_id)->get('name_gov')[0]->name_gov . " - " . $person[0]->live;



        $person = Person::create([
            'id_number' => $request->id_number,
			'f_name' => $person[0]->fname,
			's_name' => $person[0]->sname,
			'g_name' => $person[0]->gname,
			'l_name' => $person[0]->lname,
			'wife_id_number' => $request->wife_id_number,
            'wife_id_number2' => $request->wife_id_number2,
            'wife_id_number3' => $request->wife_id_number3,
            'wife_id_number4' => $request->wife_id_number4,
			'family_number' => $request->family_number,
            'number_of_children_0_2' => $request->number_of_children_0_2,
            'number_of_children_2_6' => $request->number_of_children_2_6,
            'number_of_children_6_18' => $request->number_of_children_6_18,
            'older_number' => $request->older_number,
            'address' => $address,
			'phone' => $request->phone,
			'phone2' => $request->phone2,
			'area_id' => $request->area_id,
			'class' => 'A',
			'status' => 'not-approved',
            'social_status' => $request->social_status,
            'health_status' => $request->health_status,
            'created_by' => Auth::user()->id,
            'male_number' => $request->male_number,
            'female_number' => $request->female_number,
            'zone_id' => $request->zone_id,
            'damage_type' => $request->damage_type,
        ]);


        $name = $person->f_name . ' ' . $person->s_name . ' ' . $person->g_name . ' ' . $person->l_name;
        return Redirect::back();
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $person = Person::find($id);

        return view('person.show', compact('person'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $person = Person::find($id);
        $areas = Area::all();
        return view('person.edit', compact('person', 'areas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Person $person): RedirectResponse
    {

        $personNew = $request->validate([
            'family_number' => 'required',
            'number_of_children_0_2' => 'required|numeric',
            'number_of_children_2_6' => 'required|numeric',
            'number_of_children_6_18' => 'required|numeric',
            'older_number' => 'required|numeric',
            'social_status' => 'required',
            'health_status' => 'required',
            'phone' => 'numeric',
            'phone2' => 'nullable',
            'area_id' => 'required|exists:areas,id',
            'wife_id_number' => 'nullable|string',
            'wife_id_number2' => 'nullable|string',
            'wife_id_number3' => 'nullable|string',
            'wife_id_number4' => 'nullable|string',
            'male_number' => 'required|nullable|numeric',
            'female_number' => 'required|nullable|numeric',
            'zone_id' => 'nullable|integer|exists:zones,id',
            'damage_type' => 'required|in:partial,total'
        ]);

        if ($request->social_status == 'married' && $request->wife_id_number == null){
            Session::flash('reload_js', true);
            return Redirect::back()
                ->with('error', 'ادخل رقم هوية الزوجة');
        }

        if ($request->wife_id_number != null){
            $wife = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$request->wife_id_number]);
            if (empty($wife)){
                Session::flash('reload_js', true);
                return Redirect::back()
                    ->with('error', 'رقم هوية الزوجة المدخل غير صحيح');
            }
        }

        $person->update($personNew);

        return Redirect::route('people.index')
            ->with('success', 'تم تحديث المستفيد بنجاح');
    }

    public function destroy($id): JsonResponse
    {
        Person::find($id)->delete();

        return response()->json(['success' => 'تم حذف المستفيد بنجاح']);

//        return Redirect::route('people.index')
//            ->with('success', 'تم حذف المستفيد بنجاح');
    }

    public function changeStatus($id)
    {

        $person = Person::findOrFail($id);
        $person->status = 'approved';
        $person->save();

        return response()->json(['success' => 'Status updated successfully']);
    }

    public function storeFromApi(Request $request){
        $token = DB::table('personal_access_tokens')
            ->where('token', $request->token)
            ->first();

        if ($token === null) {
            return response()->json([
                'error' => 'Invalid token',
                'code' => 401
            ]);
        }

        $user = User::findOrFail($token->tokenable_id);
        Auth::login($user);

        $rules = [
                'id_number' => 'required|numeric|unique:people,id_number',
                'family_number' => 'required',
                'number_of_children_0_2' => 'required|numeric',
                'number_of_children_2_6' => 'required|numeric',
                'number_of_children_6_18' => 'required|numeric',
                'older_number' => 'required|numeric',
                'social_status' => 'required',
                'health_status' => 'required',
                'phone' => 'numeric|unique:people,phone',
                'phone2' => 'nullable',
                'area_id' => 'required|exists:areas,id',
                'wife_id_number' => 'nullable|string',
                'wife_id_number2' => 'nullable|string',
                'wife_id_number3' => 'nullable|string',
                'wife_id_number4' => 'nullable|string',
                'male_number' => 'required|nullable|numeric',
                'female_number' => 'required|nullable|numeric',
                'zone_id' => 'nullable|integer|exists:zones,id',
            ];

            // Create a Validator instance
            $validator = Validator::make($request->all(), $rules);

            // Check if validation fails
            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors(),
                    'code' => 422 // Unprocessable Entity
                ]);
            }

            $idNumber = $request->input('id_number');
            $exists = Person::where(function($query) use ($idNumber) {
                $query->where('wife_id_number', $idNumber)
                    ->orWhere('wife_id_number2', $idNumber)
                    ->orWhere('wife_id_number3', $idNumber)
                    ->orWhere('wife_id_number4', $idNumber);
            })->exists();

            if ($exists) {

                return response()->json([
                    'error' => 'رقم الهوية هذا مضاف كزوجة لمستفيد مسجل لدينا',
                    'code' => 400 // Unprocessable Entity
                ]);
            }


            if ($request->social_status == 'married' && $request->wife_id_number == null){
                return response()->json([
                    'error' => 'ادخل رقم هوية الزوجة',
                    'code' => 400 // Unprocessable Entity
                ]);
            }

            $person = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$request->id_number]);
            if (empty($person)){
                return response()->json([
                    'error' => 'رقم الهوية المدخل غير صحيح',
                    'code' => 400 // Unprocessable Entity
                ]);
            }


            if ($request->wife_id_number != null){
                $wife = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$request->wife_id_number]);
                if (empty($wife)){
                    return response()->json([
                        'error' => 'رقم هوية الزوجة المدخل غير صحيح',
                        'code' => 400 // Unprocessable Entity
                    ]);
                }
            }

            $address = \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $person[0]->gov_id)->get('name_gov')[0]->name_gov . " - " . $person[0]->live;

            $person = Person::create([
                'id_number' => $request->id_number,
                'f_name' => $person[0]->fname,
                's_name' => $person[0]->sname,
                'g_name' => $person[0]->gname,
                'l_name' => $person[0]->lname,
                'wife_id_number' => $request->wife_id_number,
                'wife_id_number2' => $request->wife_id_number2,
                'wife_id_number3' => $request->wife_id_number3,
                'wife_id_number4' => $request->wife_id_number4,
                'family_number' => $request->family_number,
                'number_of_children_0_2' => $request->number_of_children_0_2,
                'number_of_children_2_6' => $request->number_of_children_2_6,
                'number_of_children_6_18' => $request->number_of_children_6_18,
                'older_number' => $request->older_number,
                'address' => $address,
                'phone' => $request->phone,
                'phone2' => $request->phone2,
                'area_id' => Auth::user()->area_id,
                'class' => 'A',
                'status' => 'not-approved',
                'social_status' => $request->social_status,
                'health_status' => $request->health_status,
                'created_by' => Auth::user()->id,
                'male_number' => $request->male_number,
                'female_number' => $request->female_number,
                'zone_id' => $request->zone_id,
            ]);

        return response()->json([
            'person' => $person,
            'code' => 200
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        $file = $request->file('file');
        Excel::import(new PersonsImport($request->area_id), $file);

        $failedRows = Session::get('failedRows', []);

        if (!empty($failedRows)) {
            return Excel::download(new FailedRowsExport($failedRows), 'failed_rows.xlsx');
        }


        return redirect()->back()->with('success', 'Data imported successfully.');
    }
}
