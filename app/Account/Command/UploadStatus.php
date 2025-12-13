<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\UploadStatusDTO;
use Chat\app\Middleware\UploadStatusMid;
use Chat\schema\DbConn;
/**
 *  @OA\Post(
 *      path="/uploadStatus_api",
 *      summary="This endpoint is use for uploading status",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"user_name", "file", "description"},
 *              @OA\Property(property="user_name", type="string", example="donmoen"),
 *              @OA\Property(property="file", type="string", example="2394384238324.png"),
 *              @OA\Property(property="description", type="string", example="Thank you Jesus")
 *          )
 *      ),
 *      @OA\Response(
 *          response="200",
 *          description="success"
 *      ),
 *      @OA\Response(
 *          response="400",
 *          description="bad request"
 *      ),
 *      @OA\Response(
 *          response="500",
 *          description="internal server error"
 *      )
 *  )
 */

class UploadStatus{
    private UploadStatusDTO $dto;
    private UploadStatusMid $mid;

    public function __construct(UploadStatusDTO $d, UploadStatusMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function uploadStatus(){
        $user_name = $this->mid->cleanData($this->dto->user_name);
        $file = $this->mid->cleanData($this->dto->file);
        $des = $this->mid->cleanData($this->dto->description);

    try{
        // if(!is_array($file)){
        //         echo json_encode(array("status"=>"failed", "response"=>"invalid file upload data"), JSON_PRETTY_PRINT);
        //         http_response_code(400);
        //         exit();
        // }
        $sizeAllowed = 50*1024*1024;
        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileType = $file['type'];
        $basename = basename($fileName);
        $ext = pathinfo($basename, PATHINFO_EXTENSION);
        $tolower = strtolower($ext);
        $oldfile = $file['tmp_name'];
        $time = strtotime(date('y|d|m h:s:i'));
        $hashTime = crc32($time);
        $dot = '.';
        $newFile = $basename.$hashTime.$dot.$tolower;
        if(move_uploaded_file($oldfile, $newFile)){
            echo json_encode(array("status"=>"panding", "response"=>"file under verification"), JSON_PRETTY_PRINT);
            http_response_code(200);
            if($fileType!=="png" || $fileType!=="jpg" || $fileType!=="peng" || $fileType!=="mp3"){
                echo json_encode(array("status"=>"failed", "response"=>"file format not supported or accepted"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
            elseif($fileSize > $sizeAllowed){
                echo json_encode(array("status"=>"failed", "response"=>"file to big"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
            else{
                    $insert=$this->conn->prepare("INSERT INTO _status(user_name, file, description)VALUE(:user_name, :file, :description)");
                    $insert->bindParam(":user_name", $user_name, PDO::PARAM_STR);
                    $insert->bindParam(":file", $fileName, PDO::PARAM_STR);
                    $insert->bindParam(":description", $des, PDO::PARAM_STR);
                    $insert->execute();
                    if($insert){
                       $sel=$insert;
                       $sel->prepare("SELECT * FROM _status WHERE user_name=:user_name");
                       $sel->bindParam(":user_name", $user_name, PDO::PARAM_STR);
                       if($sel->rowCount() > 0){
                            $feh = $sel;
                            $feh->fetchAll(PDO::FETCH_ASSOC);
                            $userNameStored = $feh['user_name'];
                            $FileStored = $feh['file'];
                            $desStored = $feh['description'];
                            $hold = array("user name"=>"$userNameStored", "File"=>"$FileStored", "description"=>"$desStored");
                            echo json_encode(array("status"=>"success", "response"=>"$hold"), JSON_PRETTY_PRINT);
                            http_response_code(200);
                            exit();
                       }
                       else{
                        echo json_encode(array("status"=>"failed", "response"=>"file name not found"), JSON_PRETTY_PRINT);
                        http_response_code(400);
                        exit();
                       }
                    }
                }
            }
        }
        catch(PDOException $error){
            echo json_encode(array("status"=>"fail", "response"=>$error->getMessage()), JSON_PRETTY_PRINT);
            http_response_code(400);
            exit();
        }
    }
}
?>