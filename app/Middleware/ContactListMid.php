<?php
namespace Chat\app\Middleware;

class ContactListMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}
?>