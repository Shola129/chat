<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\DeleteProfileDTO;
use Chat\app\Middleware\DeleteProfileMid;
use Chat\schema\DbConn;
/**
 *   @OA\Post(
 *      path="/deleteProfile_api",
 *      summary="This endpoint listen to deleting of profile",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"file", "email"},
 *              @OA\Property(property="file", type="string", example="7347948943.png"),
 *              @OA\Property(property="email", type="string", example="johnDn01@gmail.com")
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

class DeleteProfile{
    private DeleteProfileDTO $dto;
    private DeleteProfileMid $mid;
    private $conn;
    public function __construct(DeleteProfileDTO $d, DeleteProfileMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function deleteProfile(){
        $file = $this->mid->cleanData($this->dto->file);
        $email = $this->mid->cleanData($this->dto->email);
        try{
             //include($_SERVER['DOCUMENT_ROOT'].'/Schema/index.php');
            // $del=$connector;
            $sel=$this->conn->prepare("SELECT * FROM _userdata WHERE email=:email");
            $sel->bindParam(":email", $email, PDO::PARAM_STR);
            $sel->execute();
            if($sel->rowCount() > 0){
                $profile=" ";
                 $del=$sel;
                 $del=$this->conn->prepare("UPDATE _userdata SET profile=:profile WHERE email=:email");
                 $del->bindParam(":profile", $profile, PDO::PARAM_STR);
                 $del->bindParam(":email", $email, PDO::PARAM_STR);
                 $del->execute();
                 if($del->rowCount() > 0){
                     $hold ='';
                     echo json_encode(array("status"=>"success", "response"=>"$hold"), JSON_PRETTY_PRINT);
                     http_response_code(200);
                     exit();
                 }
                 else{
                     echo json_encode(array("status"=>"failed", "response"=>"failed to delete profile"), JSON_PRETTY_PRINT);
                     http_response_code(400);
                     exit();
                 }
            }
            else{
                echo json_encode(array("status"=>"failed","response"=>"email not found"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
    }
        catch(PDOException $error){
            echo json_encode(array("status"=>"failed", "response"=>"something went wrong your code"), JSON_PRETTY_PRINT);
            http_response_code(400);
            exit();
        }
    }
}
?>