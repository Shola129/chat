<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\UpdateAccountDTO;
use Chat\app\Middleware\UpdateAccountMid;
use Chat\app\Account\Command\UpdateAccount;
use Chat\schema\DbConn;
$getData = json_decode(file_get_contents("php://input"), true);
$datab=new DbConn();
$db=$datab->getConnection();
$dto = new UpdateAccountDTO($getData);
$mid = new UpdateAccountMid();
$logic = new UpdateAccount($dto, $mid, $db);
$logic ->updateAccount();

?>