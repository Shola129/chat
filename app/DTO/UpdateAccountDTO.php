<?php
namespace Chat\app\DTO;

class UpdateAccountDTO{
    //  public $full_name;
    public $email;
    // public $phone_number;
    public $password;
    public $phone_number;
    public $full_name;

    public function __construct(array $dataIn){
        $getData = get_object_vars($this);
        foreach($getData as $key=>$val){
            $this->$key=isset($dataIn[$key])?$dataIn[$key]:'';
        }
    }
}