<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\GetContactDTO;
use Chat\app\Middleware\GetContactMid;
use Chat\app\Account\Query\GetContact;
use Chat\schema\DbConn;
$getComeingData=json_decode(file_get_contents("php://input"), true);
$dataBase =new DbConn();
$db=$dataBase->getConnection();
$dto = new GetContactDTO($getComeingData);
$mid = new GetContactMid();
$logic = new GetContact($dto, $mid, $db);
$logic -> getContact();
// $acc = new GetContact($dto, $mid);
?>