<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class addUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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


        foreach ($users as $user) {

            $containsA = strpos($user, '(أ)') !== false;
            $containsB = strpos($user, '(ب)') !== false;

            $words = explode(' ', $user);

            $transliteratedFirstChars = array_map(function ($word) use ($transliterationMap) {
                // Check if the word starts with "ال" followed by a letter
                if (mb_substr($word, 0, 2) === 'ال') {
                    $secondChar = mb_substr($word, 2, 1); // Get the following character
                    return $transliterationMap[$secondChar] ?? ''; // Transliterate or return empty if not found
                } else {
                    $firstChar = mb_substr($word, 0, 1); // Get the first character
                    return $transliterationMap[$firstChar] ?? ''; // Transliterate or return empty if not found
                }
            }, $words);

            $username = implode('', $transliteratedFirstChars);

            $username = strtolower($username);

            if ($containsA) {
                $username .= '_a';
            } elseif ($containsB) {
                $username .= '_b';
            }
            $faker = \Faker\Factory::create();
            $username = $username . '_' . $faker->unique()->numberBetween(1, 1000);

            $area_id = null;
            $areas = Area::all();
            foreach ($areas as $area) {
                if (\Illuminate\Support\Str::contains($user, $area->name)) {
                    $area_id = $area->id;
                    break;
                }
            }

            $defaultPassword = env('SEEDER_DEFAULT_PASSWORD', 'ChangeMe@2024!');

            $user = User::create([
                'name'     => $user,
                'username' => $username,
                'phone'    => '0000000000',
                'area_id'  => $area_id,
                'email'    => $username . '@massarpal.org',
                'password' => bcrypt($defaultPassword),
            ]);

            $user->assignRole([2]);
            $user->createToken('auth_token')->plainTextToken;
        }


    }
}
