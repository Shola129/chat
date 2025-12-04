<?php
namespace Chat\app\Middleware;

class DeleteProfileMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}
?>