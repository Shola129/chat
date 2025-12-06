<?php
namespace Chat\app\DTO;

class ContactListDTO{
    public $user_name;
    public $friends;

    public function __construct(array $dataIn){
        $getData = get_object_vars($this);
        foreach($getData as $val=>$key){
            $this->$key=isset($dataIn[$key]) ? $dataIn[$key]:''; 
        }
    }
}
?>