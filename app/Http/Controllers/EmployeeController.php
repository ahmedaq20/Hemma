<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController
{
    public function index()
    {

        if (Auth::user()->hasRole('مدير النظام')){
            $schools = School::all();
        }else{
            $schools = School::where('user_id', Auth::user()->id)->with('user:id,name')->get();
        }
        return view('dashboard.edu.employee.index', compact('schools'));
    }

    public function getEmployeesJson(): JsonResponse
    {
        if (Auth::user()->hasRole('مدير النظام')){
            $employees = Employee::with('school:id,name')->get();
        }else{
            $schoolIds = School::where('user_id', Auth::user()->id)->pluck('id');
            $employees = Employee::with('school:id,name')->whereIn('school_id', $schoolIds)->get();
        }
        return response()->json($employees);
    }

    public function store(Request $request): JsonResponse
    {

        $newEmployees = $request->validate([
            'name' => 'required|string|max:255',
            'id_number' => 'required|string|max:9|unique:employees,id_number',
            'school_id' => 'required|exists:schools,id',
            'degree' => 'string|max:255',
            'specialization' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'old_school' => 'nullable|string|max:255',
            'last_address' => 'nullable|string|max:255',
            'new_address' => 'nullable|string|max:255',
        ]);

        $employee = Employee::create($newEmployees);



        return response()->json(['success' => 'Done Successfully']) ;
    }

    public function destroy($id): JsonResponse
    {
        Employee::findOrFail($id)->delete();
        return response()->json(['success' => 'تم حذف بنجاح']);
    }
}
