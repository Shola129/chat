<?php
namespace Chat\app\DTO;

class InfoDTO{
    public $user_name;
    
    public function __construct(array $dataIn){
        $getObj = get_object_vars($this);
        foreach($getObj as $key=>$value){
            $this->$key=isset($dataIn[$key]) ? $dataIn[$key]:'';
        }
    }
}