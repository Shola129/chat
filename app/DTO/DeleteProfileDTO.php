<?php
namespace Chat\app\DTO;

class DeleteProfileDTO{
    // public $file;
    public $email;
    public function __construct(array $dataIn){
        $getData = get_object_vars($this);
        foreach($getData as $key=>$val){
            $this->$key=isset($dataIn[$key])?$dataIn[$key]:'';
        }
    }
}