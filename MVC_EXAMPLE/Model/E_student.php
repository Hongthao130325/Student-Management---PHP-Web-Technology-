<?php
class E_Student {
    public $id, $name, $age, $university;

    public function __construct($id, $name, $age, $university) {
        $this->id = $id;
        $this->name = $name;
        $this->age = $age;
        $this->university = $university;
    }
}
?>
