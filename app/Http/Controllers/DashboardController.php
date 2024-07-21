<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Person;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController
{
    public function index()
    {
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
        }else{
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
                ->orWhere('phone' ,null)
                ->orWhere('social_status', null)
                ->count();
            $numberOfAreas = null;
            $numberOfProjects = null;
        }

        return view('dashboard.index', [
            'numberOfPersons' => $numberOfPersons,
            'numberOfAcceptPersons' => $numberOfAcceptPersons,
            'numberOfPatients' => $numberOfPatients,
            'numberOfAreas' => $numberOfAreas,
            'numberOfProjects' => $numberOfProjects,
            'notComplete' => $notComplete,
        ]);
    }
}
