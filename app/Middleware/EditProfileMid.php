<?php
namespace Chat\app\Middleware;

class EditProfileMid{
    public function cleanData($data){
        // If data is an array (e.g. a $_FILES-like entry), return as-is
        if (is_array($data)) {
            return $data;
        }

        if (is_null($data)) {
            return '';
        }

        // Ensure we cast to string before trimming and escaping
        return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
    }
}
?>