<?php
namespace Chat\app\Middleware;

class InfoMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}