<?php
namespace Chat\app\DTO;

class RegDTO{
    public $full_name;
    public $email;
    public $phone_number;
    public $password;
    public $profile;
    public function __construct(array $dataIn){
        $getData = get_object_vars($this);
        foreach($getData as $key=>$val){
            $this->$key=isset($dataIn[$key])?$dataIn[$key]:'';
        }
    }
}
?>