<?php
namespace Chat\app\Account\Controller;
use Chat\app\Account\Query\Login;
use Chat\app\DTO\LogDTO;
use Chat\app\Middleware\LogMid;
use Chat\schema\DbConn;
$getData = json_decode(file_get_contents("php://input"), true);
$database = new DbConn();
$db = $database->getConnection();
$dto = new LogDTO($getData);
$mid = new LogMid();
$acc = new Login($dto, $mid, $db);
$acc->loginUser();

?>