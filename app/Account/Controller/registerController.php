<?php
namespace Chat\app\Account\Controller;
use Chat\app\Account\Register;
use Chat\app\DTO\RegDTO;
use Chat\app\Middleware\RegMid;
$getComingData = json_decode(file_get_contents("php:input"), true);
$dto = new RegDTO($getComingData);
$mid = new RegMid();
$acc = new Register($dto, $mid);
$acc->regUser();
?>