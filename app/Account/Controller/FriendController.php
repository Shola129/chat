<?php
namespace Chat\app\Account\Controller;
use Chat\app\DTO\FriendsDTO;
use Chat\app\Middleware\FriendsMid;
use Chat\app\Account\Command\Friends;
use Chat\schema\DbConn;
$getData=json_decode(file_get_contents("php://input"), true);
$database = new DbConn();
$db=$database->getConnection();
$dto = new FriendsDTO($getData);
$mid = new FriendsMid();
$logic = new Friends($dto, $mid, $db);
$logic->friends();
?>