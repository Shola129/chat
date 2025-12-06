<?php
namespace Chat\app\Account\Controller;

use Chat\app\DTO\UploadStatusDTO;
use Chat\app\Middleware\UploadStatusMid;
use Chat\app\Account\Command\UploadStatus;;
use Chat\schema\DbConn;
$getInComingData = json_decode(file_get_contents("php://input"), true);
$datab = new DbConn;
$db=$datab->getConnection();
$dto = new UploadStatusDTO($getInComingData);
$mid = new UploadStatusMid();
$logic = new UploadStatus($dto, $mid, $db);
$logic -> uploadStatus();

?>