<?php
namespace Chat\app\Middleware;

class EditUsNameMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}