<?php
//
//namespace App\Imports;
//
//use App\Models\Person;
//use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\Session;
//use Maatwebsite\Excel\Concerns\ToModel;
//use Illuminate\Support\Facades\DB;
//
//class PersonsImport implements ToModel
//{
//    protected $area_id;
//    protected $failedRows = [];
//    public function __construct($area_id)
//    {
//        $this->area_id = $area_id;
//    }
//
//    /**
//    * @param array $row
//    *
//    * @return \Illuminate\Database\Eloquent\Model|null
//    */
//    public function model(array $row)
//    {
//
//        try {
//            $person = DB::table('sgaza')->where('id', $row[2])->first();
//            if (empty($person)) {
//                $this->failedRows[] = array_merge($row, ['الشخص غير موجود في السجل المدني']);
//                return null;
//            }
//
//            if (!empty($row[4])) {
//                $wife = DB::table('sgaza')->where('id', $row[4])->first();
//                if (empty($wife)) {
//                    $this->failedRows[] = array_merge($row, ['الزوجة غير موجودة في السجل المدني']);
//                    return null;
//                }
//            }
//
//            $existingPerson = Person::where('id_number', $row[2])->first();
//            if ($existingPerson) {
//                $this->failedRows[] = array_merge($row, ['هذا المستفيد موجود مسبقاً']);
//                return null;
//            }
//
//            $address = \Illuminate\Support\Facades\DB::table('gov')->where('id_gov', $person[0]->gov_id)->get('name_gov')[0]->name_gov . " - " . $person[0]->live;
//
//            $existingPhone = Person::where('phone', $row[5])->first();
//            if ($existingPhone) {
//                $this->failedRows[] = array_merge($row, ['رقم الجوال متكرر']);
//                return null;
//            }
//
//            return new Person([
//                'id_number' => $row[2],
//                'f_name' => $person[0]->fname,
//                's_name' => $person[0]->sname,
//                'g_name' => $person[0]->gname,
//                'l_name' => $person[0]->lname,
//                'wife_id_number' => $row[4],
//                'wife_id_number2' => null,
//                'wife_id_number3' => null,
//                'wife_id_number4' => null,
//                'family_number' => ($row[6] ?: 0) + ($row[7] ?: 0),
//                'number_of_children_0_2' => $row[9] ?: 0,
//                'number_of_children_2_6' => 0,
//                'number_of_children_6_18' => 0,
//                'older_number' => $row[12] ?: 0,
//                'address' => $address,
//                'phone' => !empty($row[5]) ? $row[5] : null,
//                'phone2' => $row[15],
//                'area_id' => $this->area_id,
//                'class' => 'A',
//                'status' => 'not-approved',
//                'social_status' => !empty($row[4]) ? 'married' : 'unmarried',
//                'health_status' => 'good',
//                'created_by' => Auth::user()->id,
//                'male_number' => $row[6] ?: 0,
//                'female_number' => $row[7] ?: 0,
//                'zone' => $row[14],
//            ]);
//
//        }catch (\Exception $e){
//            $this->failedRows[] = array_merge($row, [$e->getMessage()]);
//            return null;
//        }
//    }
//
//    public function __destruct()
//    {
//        Session::put('failedRows', $this->failedRows);
//    }
//}


namespace App\Imports;

use App\Models\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Concerns\ToModel;

class PersonsImport implements ToModel
{
    protected int $area_id;
    protected array $failedRows = [];

    public function __construct($area_id)
    {
        $this->area_id = (int)$area_id;
    }

    public function model(array $row)
    {
        try {
            // حماية من الصفوف الفارغة أو صف الهيدر (حسب ملفك)
            $idNumber = $row[2] ?? null;
            if (empty($idNumber)) {
                $this->failedRows[] = array_merge($row, ['رقم الهوية غير موجود في الملف']);
                return null;
            }

            // الشخص من السجل المدني
            $person = DB::table('sgaza')->where('id', $idNumber)->first();
            if (!$person) {
                $this->failedRows[] = array_merge($row, ['الشخص غير موجود في السجل المدني']);
                return null;
            }

            // الزوجة (اختياري)
            $wifeId = $row[4] ?? null;
            if (!empty($wifeId)) {
                $wife = DB::table('sgaza')->where('id', $wifeId)->first();
                if (!$wife) {
                    $this->failedRows[] = array_merge($row, ['الزوجة غير موجودة في السجل المدني']);
                    return null;
                }
            }

            // تكرار مستفيد
            $existingPerson = Person::where('id_number', $idNumber)->exists();
            if ($existingPerson) {
                $this->failedRows[] = array_merge($row, ['هذا المستفيد موجود مسبقاً']);
                return null;
            }

            // العنوان
            $govName = DB::table('gov')->where('id_gov', $person->gov_id)->value('name_gov');
            $address = trim(($govName ?? '') . ' - ' . ($person->live ?? ''));

            // تكرار رقم الجوال (تجاهل الفاضي)
            $phone = $row[5] ?? null;
            $phone = !empty($phone) ? $phone : null;

            if (!empty($phone) && Person::where('phone', $phone)->exists()) {
                $this->failedRows[] = array_merge($row, ['رقم الجوال متكرر']);
                return null;
            }

            // أرقام
            $male = (int)($row[6] ?? 0);
            $female = (int)($row[7] ?? 0);

            return new Person([
                'id_number' => $idNumber,

                'f_name' => $person->fname ?? null,
                's_name' => $person->sname ?? null,
                'g_name' => $person->gname ?? null,
                'l_name' => $person->lname ?? null,

                'wife_id_number' => $wifeId,
                'wife_id_number2' => null,
                'wife_id_number3' => null,
                'wife_id_number4' => null,

                'male_number' => $male,
                'female_number' => $female,
                'family_number' => $male + $female,

                'number_of_children_0_2' => (int)($row[9] ?? 0),
                'number_of_children_2_6' => 0,
                'number_of_children_6_18' => 0,
                'older_number' => (int)($row[12] ?? 0),

                'address' => $address,

                'phone' => $phone,
                'phone2' => $row[15] ?? null,

                'area_id' => $this->area_id,
                'class' => 'A',
                'status' => 'not-approved',

                'social_status' => !empty($wifeId) ? 'married' : 'unmarried',
                'health_status' => 'good',

                'created_by' => Auth::id(),
                'zone' => $row[14] ?? null,
            ]);
        } catch (\Throwable $e) {
            $this->failedRows[] = array_merge($row, [$e->getMessage()]);
            return null;
        }
    }

    public function __destruct()
    {
        Session::put('failedRows', $this->failedRows);
    }
}
