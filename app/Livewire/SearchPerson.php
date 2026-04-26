<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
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
    public $number ;
    public $oldName ;
    protected $personName;

    public $isDisabled = false;

    public function mount($id, $label, $number,$oldName = null, $_id = null, $id_number = null, $wife_id_number = null, $wife_id_number2 = null, $wife_id_number3 = null, $wife_id_number4 = null )
    {
        $this->_id = $_id;
        $this->id = $id;
        $this->label = $label;
        $this->number = $number;
        $this->oldName = $oldName;
        $this->id_number = $id_number ?? $number;
        $this->wife_id_number = $wife_id_number ?? $number;
        $this->wife_id_number2 = $wife_id_number2 ?? $number;
        $this->wife_id_number3 = $wife_id_number3 ?? $number;
        $this->wife_id_number4 = $wife_id_number4 ?? $number;
        $this->personName = $this->oldName;
        $this->isDisabled = Route::currentRouteName() === 'people.edit' && $id == 'id_number';

    }

    public function searchPerson()
    {

        $searchValue = $this->id_number ?? $this->wife_id_number ?? $this->wife_id_number2 ?? $this->wife_id_number3 ?? $this->wife_id_number4;

        if (!$searchValue) {
            $this->personName = 'من فضلك ادخل رقم هوية';
            return ;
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
