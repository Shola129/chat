<?php
namespace Chat\app\Middleware;

class UploadStatusMid{
    public function cleanData($data){
        return htmlspecialchars(trim($data));
    }
}
?>