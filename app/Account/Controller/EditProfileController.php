<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\EditProfileDTO;
use Chat\app\Middleware\EditProfileMid;
use Chat\app\Account\Command\EditProfile;
use Chat\schema\DbConn;
$getData = json_decode(file_get_contents("php://input"), true);
$database = new DbConn();
$db =$database->getConnection();
$dto = new EditProfileDTO($getData);
$mid = new EditProfileMid();
$logic = new EditProfile($dto, $mid, $db);
$logic ->editProfile();
?>