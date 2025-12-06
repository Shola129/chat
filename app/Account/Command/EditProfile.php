<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\EditProfileDTO;
use Chat\app\Middleware\EditProfileMid;
use Chat\schema\DbConn;
/**
 *   @OA\Post(
 *      path="/editProfile_api",
 *      summary="This endpoint listen to uploading and editting of profile",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"file", "phone_number"},
 *              @OA\Property(property="file", type="string", example="840558585843.png"),
 *              @OA\Property(property="phone_number", type="string", example="+0840858")
 *          )
 *      ),
 *      @oA\Response(
 *          response=200,
 *          description="success"
 *      ),
 *      @OA\Response(
 *          response=400,
 *          description="bad resquest"
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="internal server error"
 *      )
 *  )
 */

class EditProfile{
    private EditProfileDTO $dto;
    private EditProfileMid $mid;
    private $conn;
    public function __construct(EditProfileDTO $d, EditProfileMid $m, PDO $db){    
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function editProfile(){
       $file= $this->mid->cleanData($this->dto->file);
        $phone_number = $this->mid->cleanData($this->dto->phone_number);
        try{
            // $file=$_FILES[];
            //$fileName =$file(array(['name']));
            // $fileSize = $_FILES["$file"]['size'];
            // $fileType = $_FILES["$file"]['type'];
            $basename =basename($file);
            $ext = pathinfo($basename, PATHINFO_EXTENSION);
            $tolower =strtolower($ext);
            $oldfile =$_FILES["{$file}"]['tmp_name'];
            $time =strtotime(date("y|d|m h:s:i"));
            $hashTime = crc32($time);
            $dot ='.';
            $newFile =$basename.$hashTime.$dot.$tolower;
            if(move_uploaded_file($newFile, $oldfile)){
                    $upd =$this->conn->prepare("UPDATE _userdata SET profile_picture=':profile_picture' WHERE phone_number=':phone_number'");
                    $upd ->bindParam(":profile_picture", $file, PDO::PARAM_STR);
                    $upd ->bindParam(":phone_number", $phone_number, PDO::PARAM_STR);
                    $upd ->execute();
                    if($upd->rowCount() > 1){
                       $sel=$upd;
                       $sel->prepare("SELECT * FROM _userdata WHERE phone_number=:phone_number");
                       $sel->bindParam(":phone_number", $phone_number, POD::PARAM_STR);
                       $sel->execute();
                       if($sel->rowCount() > 0){
                        $feh=$sel;
                        $fel=$this->conn=fetchAll(PDO::FETCH_ASSOC);
                            $profile=$feh['profile_picture'];
                            echo json_encode(array("status"=>"success", "response"=>"$profile"), JSON_PRETTY_PRINT);
                            http_response_code(200);
                            exit();
                       }
                    }
                    else{
                        echo json_encode(array("status"=>"failed", "reponse"=>"uploading failed"), JSON_PRETTY_PRINT);
                        http_response_code(400);
                        exit();
                    }
                }
            }
        catch(PDOException $error){
            echo json_encode(array("status"=>"failed", "response"=>"something went your code"), JSON_PRETTY_PRINT).$error->getMessage();
            http_response_code(400);
            exit();    
        }
        
    }
} 
?>