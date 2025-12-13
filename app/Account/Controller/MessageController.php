<?php
    namespace Chat\app\Account\Controller;
    use Chat\app\Account\Command\Message;
    use Chat\app\DTO\MessageDTO;
    use Chat\app\Middleware\MessageMid;
    use Chat\schema\DbConn;
    $getComingData = json_decode(file_get_contents("php://input"), true);
    $database =new DbConn;
    $db=$database->getConnection();
    $dto = new MessageDTO($getComingData);
    $mid = new MessageMid();
    $acc=new Message($dto, $mid, $db);
    $acc->message();
?>