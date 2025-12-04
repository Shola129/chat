<?php
namespace Chat\app\Middleware;

class GetContactMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}
?>