<?php
namespace Chat\app\DTO;

class LogDTO{
    public $phone_number;
    public $password;
    public function __construct(array $dataIn){
        $getData =get_object_vars($this);
        foreach($getData as $key=>$value){
            $this->$key= isset($dataIn[$key]) ? $dataIn[$key] : "";
        }
    }
}