<?php
namespace Chat\app\Middleware;

class MessageMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}