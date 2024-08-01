<?php

namespace App\Imports;

use App\Models\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Concerns\ToModel;

class PersonsImport implements ToModel
{
    protected $area_id;
    protected $failedRows = [];
    public function __construct($area_id)
    {
        $this->area_id = $area_id;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        try {
            $person = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$row[2]]);
            if (empty($person)) {
                $this->failedRows[] = array_merge($row, ['الشخص غير موجود في السجل المدني']);
                return null;
            }

            $wife = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$row[4]]);
            if (empty($wife)) {
                $this->failedRows[] = array_merge($row, ['الزوجة غير موجودة في السجل المدني']);
                return null;
            }

            $existingPerson = Person::where('id_number', $row[2])->first();
            if ($existingPerson) {
                $this->failedRows[] = array_merge($row, ['هذا المستفيد موجود مسبقاً']);
                return null;
            }

            $address = \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $person[0]->gov_id)->get('name_gov')[0]->name_gov . " - " . $person[0]->live;

            $existingPhone = Person::where('phone', $row[5])->first();
            if ($existingPhone) {
                $this->failedRows[] = array_merge($row, ['رقم الجوال متكرر']);
                return null;
            }

            return new Person([
                'id_number' => $row[2],
                'f_name' => $person[0]->fname,
                's_name' => $person[0]->sname,
                'g_name' => $person[0]->gname,
                'l_name' => $person[0]->lname,
                'wife_id_number' => $row[4],
                'wife_id_number2' => null,
                'wife_id_number3' => null,
                'wife_id_number4' => null,
                'family_number' => $row[6] ?: 0 + $row[7] ?: 0,
                'number_of_children_0_2' => $row[9] ?: 0,
                'number_of_children_2_6' => 0,
                'number_of_children_6_18' => 0,
                'older_number' => $row[12] ?: 0,
                'address' => $address,
                'phone' => $row[5] ?: 000,
                'phone2' => $row[15],
                'area_id' => $this->area_id,
                'class' => 'A',
                'status' => 'not-approved',
                'social_status' => $row[4] ? 'married' : 'unmarried',
                'health_status' => 'good',
                'created_by' => Auth::user()->id,
                'male_number' => $row[6] ?: 0,
                'female_number' => $row[7] ?: 0,
                'zone' => $row[14],
            ]);

        }catch (\Exception $e){
            $this->failedRows[] = array_merge($row, [$e->getMessage()]);
            return null;
        }
    }

    public function __destruct()
    {
        Session::put('failedRows', $this->failedRows);
    }
}
