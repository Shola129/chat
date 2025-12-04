<?php
namespace Chat\app\Account\Controller;
use Chat\app\Account\ContactList;
use Chat\app\Account\DTO\ContactListDTO;
use Chat\app\Account\Middleware\ContactListMid;
$getComingData = json_decode(file_get_contents("php:input"), true);

$dto = new ContactListDTO($getComingData);
$mid = new ContactListMid();
$fri = new ContactList($dto, $mid);
$fri -> contactList();
?>