<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\DeleteProfiletDTO;
use Chat\app\Middleware\DeleteProfileMid;
use Chat\app\Account\Command\DeleteProfile;
$getData = json_decode(file_get_contents("php:input"), true);

$dto = new DeleteProfiletDTO($getData);
$mid = new DeleteProfileMid();
$logic = new DeleteProfile($dto, $mid);
$logic -> deleteProfile();

?>