<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\UpdateAccountDTO;
use Chat\app\Middleware\UpdateAccountMid;
use Chat\app\Account\Command\UpdateAccount;
$getData = json_decode(file_get_contents("php:input"), true);

$dto = new UpdateAccountDTO($getData);
$mid = new UpdateAccountMid();

$logic = new UpdateAccount($dto, $mid);
$logic ->updateAccount();

?>