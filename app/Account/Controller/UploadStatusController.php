<?php
namespace Chat\app\Account\Controller;

use Chat\app\DTO\UploadStatusDTO;
use Chat\app\Middleware\UploadStatusMid;
use Chat\app\Account\Command\UploadStatus;;

$getInComingData = json_decode(file_get_contents("php:input"), true);

$dto = new UploadStatusDTO($getInComingData);
$mid = new UploadStatusMid();
$logic = new UploadStatus($dto, $mid);
$logic -> uploadStatus();

?>