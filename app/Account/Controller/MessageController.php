<?php
    namespace Chat\app\Account\Controller;
    use Chat\app\Account\Command\Message;
    use Chat\app\DTO\MessageDTO;
    use Chat\app\Middleware\MessageMid;
    $getComingData = json_decode(file_get_contents("php:input"), true);

    $dto = new MessageDTO($getComingData);
    $mid = new MessageMid();

    $acc=new Message($dto, $mid);
    $acc->Mes();
?>