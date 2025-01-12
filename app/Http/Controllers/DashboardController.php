<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Employee;
use App\Models\Person;
use App\Models\Project;
use App\Models\School;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController
{
    public function index()
    {
        $numberOfPersons = null;
        $numberOfAcceptPersons = null;
        $numberOfPatients = null;
        $numberOfAreas = null;
        $numberOfProjects = null;
        $notComplete = null;
        $numberOfSchools = null;
        $numberOfStudents = null;
        $numberOfEmployees = null;

        if (Auth::user()->hasRole('مدير النظام')){
            $numberOfPersons = Person::count();
            $numberOfAcceptPersons = Person::where('status', 'approved')->count();
            $numberOfPatients = Person::whereNot('health_status', 'good')->count();
            $numberOfAreas = Area::count();
            $numberOfProjects = Project::count();
            $notComplete = Person::where('social_status', 'married')
                ->where('wife_id_number', null)
                ->orWhere('phone' ,null)
                ->orWhere('social_status', null)
                ->count();

            // for edu section
            $numberOfSchools = School::count();
            $numberOfStudents = Student::count();
            $numberOfEmployees = Employee::count();
        }else{
            if (Auth::user()->hasRole('مدخل بيانات')) {
                $userArea = Auth::user()->area_id;
                $numberOfPersons = Person::where('area_id', $userArea)->count();
                $numberOfAcceptPersons = Person::where('status', 'approved')
                    ->where('area_id', $userArea)
                    ->count();
                $numberOfPatients = Person::whereNot('health_status', 'good')
                    ->where('area_id', $userArea)
                    ->count();
                $notComplete = Person::where('area_id', $userArea)
                    ->where('social_status', 'married')
                    ->where('wife_id_number', null)
                    ->orWhere('phone', null)
                    ->orWhere('social_status', null)
                    ->count();
            }

            // for edu section
            $userId = Auth::user()->id;
            $schoolIds = School::where('user_id', $userId)->pluck('id');

            $numberOfSchools = School::where('user_id', $userId)->count();
            $numberOfStudents = Student::whereIn('school_id', $schoolIds)->count();
            $numberOfEmployees = Employee::whereIn('school_id', $schoolIds)->count();
        }

        return view('dashboard.index', [
            'numberOfPersons' => $numberOfPersons,
            'numberOfAcceptPersons' => $numberOfAcceptPersons,
            'numberOfPatients' => $numberOfPatients,
            'numberOfAreas' => $numberOfAreas,
            'numberOfProjects' => $numberOfProjects,
            'notComplete' => $notComplete,
            'numberOfSchools' => $numberOfSchools,
            'numberOfStudents' => $numberOfStudents,
            'numberOfEmployees' => $numberOfEmployees,
        ]);
    }
}
