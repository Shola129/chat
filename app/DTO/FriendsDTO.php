<?php
namespace Chat\app\DTO;

class FriendsDTO{
    public $user_name;
    public $friend;
    public function __construct(array $dataIn){
        $getData = get_object_vars($this);
        foreach($getData as $key=>$val){
            $this->$key=isset($dataIn[$key])?$dataIn[$key]:'';
        }
    }
}