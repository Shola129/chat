<?php
namespace Chat\app\Middleware;

class EditProfileMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}
?>