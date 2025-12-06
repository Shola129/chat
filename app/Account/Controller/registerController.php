<?php
namespace Chat\app\Account\Controller;
use Chat\app\Account\Command\Register;
use Chat\app\DTO\RegDTO;
use Chat\app\Middleware\RegMid;
use Chat\schema\DbConn;
$getComingData = json_decode(file_get_contents("php://input"), true);
$database = new DbConn();
$db = $database->getConnection();
$dto = new RegDTO($getComingData);
$mid = new RegMid();
$acc = new Register($dto, $mid, $db);
$acc->registerUser();
?>