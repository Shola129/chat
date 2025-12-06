<?php
namespace Chat\app\Account\Controller;
use Chat\app\Account\Command\ContactList;
use Chat\app\DTO\ContactListDTO;
use Chat\app\Middleware\ContactListMid;
use Chat\schema\DbConn;
$getComingData = json_decode(file_get_contents("php://input"), true);
$database = new DbConn();
$db=$database->getConnection();
$dto = new ContactListDTO($getComingData);
$mid = new ContactListMid();
$fri = new ContactList($dto, $mid, $db);
$fri->contactList();
?>