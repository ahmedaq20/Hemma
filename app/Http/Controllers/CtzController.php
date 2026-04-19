<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CtzController extends Controller
{
    /**
     * Show the CTZ search form.
     */
    public function index()
    {
        $personR = null;
        return view('ctz.search', compact('personR'));
    }

    /**
     * Search for a person by ID number and display results.
     */
    public function result(Request $request)
    {
        if (!$request->has('id_num')) {
            return redirect()->route('ctz.index');
        }

        $id = $request->input('id_num');
        $person = DB::select("SELECT * FROM sgaza WHERE id = ?", [$id]);

        if (empty($person)) {
            return view('ctz.search', ['personR' => null, 'relation' => null]);
        }

        $personR = $person[0];

        // Pre-fetch birth place
        $regResult = DB::table('reg')->where('id_reg', $personR->CI_BIRTH_CD)->first();
        $personR->birth_place = $regResult ? $regResult->name_reg : '--';

        // Pre-fetch residence gov name
        $govResult = DB::table('gov')->where('id_gov', $personR->gov_id)->first();
        $personR->gov_name = $govResult ? $govResult->name_gov : '--';

        // Fetch family relations
        $relation = DB::table('sgaza as s')
            ->leftJoin('relations as r', 'r.CF_ID_RELATIVE', '=', 's.id')
            ->select('s.*', 'r.CF_RELATIVE_CD as relation_mumber')
            ->where('r.CF_ID_NUM', $personR->id)
            ->get();

        // Pre-fetch gov names for all relations in a single query (prevents N+1)
        $relationGovIds = $relation->pluck('gov_id')->unique()->filter();
        $govNamesMap = DB::table('gov')
            ->whereIn('id_gov', $relationGovIds)
            ->pluck('name_gov', 'id_gov');
        foreach ($relation as $r) {
            $r->gov_name = $govNamesMap[$r->gov_id] ?? '--';
        }

        return view('ctz.search', compact('personR', 'relation'));
    }

    /**
     * Return person data as JSON (used by form autofill).
     */
    public function resultJson(Request $request)
    {
        $id = $request->input('id_number');
        $person = DB::select("SELECT * FROM sgaza WHERE id = ?", [$id]);

        if (empty($person)) {
            return response()->json([]);
        }

        $govName = DB::table('gov')
            ->where('id_gov', $person[0]->gov_id)
            ->value('name_gov') ?? '';

        $person[0]->address = $govName . ' - ' . $person[0]->live;

        return response()->json($person);
    }
}
