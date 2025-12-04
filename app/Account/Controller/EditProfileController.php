<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\EditProfiletDTO;
use Chat\app\Middleware\EditProfileMid;
use Chat\app\Account\Command\EditProfile;
$getData = json_decode(file_get_contents("php:input"), true);

$dto = new EditProfiletDTO($getData);
$mid = new EditProfileMid();
$logic = new EditProfile($dto, $mid);
$logic -> editProfile();
?>