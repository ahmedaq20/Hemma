<?php

namespace App\Livewire;

use Livewire\Component;

class SearchPerson extends Component
{

    public $id_number  ;
    public $wife_id_number  ;
    public $wife_id_number2  ;
    public $wife_id_number3  ;
    public $wife_id_number4 ;
    public $name;
    public $id ;
    public $_id ;
    public $label ;

    protected $personName;

    public function mount($id, $label, $_id = null)
    {
        $this->_id = $_id;
        $this->id = $id;
        $this->label = $label;
    }

    public function searchPerson()
    {
        $searchValue = $this->id_number ?? $this->wife_id_number ?? $this->wife_id_number2 ?? $this->wife_id_number3 ?? $this->wife_id_number4;

        if (!$searchValue) {
            $this->personName = 'من فضلك ادخل رقم هوية';
            return;
        }
        $person = \Illuminate\Support\Facades\DB::select("SELECT * FROM sgaza WHERE id = ?", [$searchValue]);
        if (!empty($person)) {
            $this->personName = $person[0]->fname . " " . $person[0]->sname . " " . $person[0]->gname . " " . $person[0]->lname;
        } else {
            $this->personName = 'لا يوجد معلومات';
        }
    }

    public function render()
    {
        return view('livewire.search-person', [
            'personName' => $this->personName,
        ]);
    }
}
