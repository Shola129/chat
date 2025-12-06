<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\DeleteProfileDTO;
use Chat\app\Middleware\DeleteProfileMid;
use Chat\app\Account\Command\DeleteProfile;
use Chat\schema\DbConn;
$getData = json_decode(file_get_contents("php://input"), true);
$datab = new DbConn;
$db = $datab->getConnection();
$dto = new DeleteProfileDTO($getData);
$mid = new DeleteProfileMid();
$logic = new DeleteProfile($dto, $mid, $db);
$logic ->deleteProfile();

?>