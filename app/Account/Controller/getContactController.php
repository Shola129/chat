<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\GetContactDTO;
use Chat\app\Middleware\GetContacMid;
use Chat\app\Account\Command\GetContact;
$getComeingData  = json_decode(file_get_contents("php:input"), true);

$dto = new GetContactDTO($getComeingData);
$mid = new GetContacMid();
$logic = new GetContact($dto, $mid);
$logic -> getContact();
// $acc = new GetContact($dto, $mid);
?>