<?php
namespace Chat\app\Account\Controller;
use Chat\app\Account\Query\Login;
use Chat\app\DTO\LogDTO;
use Chat\app\Middleware\LogMid;
$getData = json_decode(file_get_contents("php://input"), true);

$dto = new LogDTO($getData);
$mid = new LogMid();
$acc = new Login($dto, $mid);
$acc->loginUser();
?>