<?php
namespace Chat\app\Controller;

use Chat\app\Account\Command\EditUsName;
use Chat\app\DTO\EditUsNameDTO;
use Chat\app\Middleware\EditUsNameMid;
use Chat\schema\DbConn;

$getData = json_decode(file_get_contents("php://input"), true);
$dto = new EditUsNameDTO($getData);
$mid = new EditUsNameMid();
$dataBase = new DbConn;
$db = $dataBase->getConnection();
$logic = new EditUsName($dto, $mid, $db);
$logic->editUsName();

?>