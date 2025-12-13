<?php
namespace Chat\app\Controller;

use Chat\app\Account\Query\Info;
use Chat\app\DTO\InfoDTO;
use Chat\app\Middleware\InfoMid;
use Chat\schema\DbConn;

$getData = json_decode(file_get_contents("php://input"), true);
$dto = new InfoDTO($getData);
$mid = new InfoMid();
$dataBase = new DbConn;
$db = $dataBase->getConnection();
$logic = new Info($dto, $mid, $db);
$logic->info();

?>