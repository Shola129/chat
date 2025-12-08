<?php
namespace Chat\app\Middleware;

class FriendsMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}
?>