<?php
namespace Chat\app\Middleware;

class UpdateAccountMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
     public function verfiyPwd($pwd){
        if(strlen($pwd) >= 6){
            $hash=md5($pwd);
            return $hash;
        }
        else{
            echo json_encode(array("status"=>"fail", "response"=>"password must be aleast 6 or more characters"), JSON_PRETTY_PRINT);
        }
    }
}
?>