<?php
namespace Chat\app\DTO;

class MessageDTO{
    // public $sender_id;
    // public $receiver_id;
    public $message;
    public $time;
    public $receiver_id;
    public $sender_id;
    public function __construct(array $dataIn){
        $getData = get_object_vars($this);
        foreach($getData as $key => $val){
            $this->$key=isset($dataIn[$key]) ? $dataIn[$key] :'';
        }
    }
} 
?>