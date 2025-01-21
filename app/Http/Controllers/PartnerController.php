<?php

namespace App\Http\Controllers;

use App\Models\partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerController
{
    public function index()
    {
        return view('dashboard.partner.index');
    }

    public function getPartnerJson(): JsonResponse
    {
        $partners = Partner::all();
        return response()->json($partners);
    }
}
