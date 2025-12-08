<?php
namespace Chat\app\Account\Command;

use Chat\app\DTO\UpdateAccountDTO;
use Chat\app\Middleware\UpdateAccountMid;
use PDO;
use PDOException;
use OpenApi\Annotations as OA;
use Chat\schema\DbConn;
/**
 *  @OA\Post(
 *      path="/updateAccount_api",
 *      summary="This endpoint listen to updating account",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(  
 *              required={ "email", "password", "phone_number", "full_name"},
 *              @OA\Property(property="email", type="string", example="donjohn@gmail.com"),
 *              @OA\Property(property="password", type="string", example="3sd8ejk372"),
 *              @OA\Property(property="phone_number", type="string", example="0900802377"),
 *              @OA\Property(property="full_name", type="string", example="Tomide marthins")
 *          )
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="success"
 *      ),
 *      @OA\Response(
 *          response=400,
 *          description="bad request"
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="internal server error"
 *      )
 *  )
 */

class UpdateAccount{
    private UpdateAccountDTO $dto;
    private UpdateAccountMid $mid;
    private  $conn;
    public function __construct(UpdateAccountDTO $d, UpdateAccountMid $m, PDO $db){
       $this->dto=$d;
       $this->mid=$m;
       $this->conn=$db;
    }

    public function updateAccount(){
        // $full_name = $this->mid->cleanData($this->dto->full_name);
        $email = $this->mid->cleanData($this->dto->email);
        $pass_word = $this->mid->verfiyPwd($this->dto->password);
        // $phone_number = $this->mid->cleanData($this->dto->phone_number);
        $phone_number =$this->mid->cleanData($this->dto->phone_number);
        $full_name =$this->mid->cleanData($this->dto->full_name);
        try{
            $selmail=$this->conn->prepare("SELECT * FROM  _userdata WHERE email=:email");
            $selmail->bindParam(":email", $email, PDO::PARAM_STR);
            $selmail->execute();
            if($selmail->rowCount() > 0){
             $upd=$selmail;
                 $upd=$this->conn->prepare("UPDATE _userdata 
                                            SET password=:password, phone_number=:phone_number, full_name=:full_name
                                            WHERE email=:email");
                //  $upd->bindParam(":full_name", $full_name, PDO::PARAM_STR);
                 $upd->bindParam(":password", $pass_word, PDO::PARAM_STR);
                //  $upd->bindParam(":phone_number", $phone_number, PDO::PARAM_STR);
                 $upd->bindParam(":email", $email, PDO::PARAM_STR);
                 $upd->bindParam(":phone_number", $phone_number, PDO::PARAM_STR);
                 $upd->bindParam(":full_name", $full_name, PDO::PARAM_STR);
                 $upd->execute();
                 if($upd->rowCount() > 0){
                     $sel=$upd;
                     $sel=$this->conn->prepare("SELECT * FROM _userdata WHERE email=:email");
                     $sel->bindParam(":email", $email, PDO::PARAM_STR);
                     $sel->execute();
                     if($sel->rowCount() > 0){
                         $feh=$sel->fetchAll(PDO::FETCH_ASSOC);
                         echo json_encode(array("status"=>"success", "response"=>$feh), JSON_PRETTY_PRINT);
                         http_response_code(200);
                         exit();
                     }
                 }
            }
            else{
                echo json_encode(array("status"=>"failed","response"=>"email not found"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
        }
        catch(PDOException $error){
            echo json_encode(array("status"=>"fail", "response"=>$error->getMessage()), JSON_PRETTY_PRINT);
            http_response_code(400);
            exit();
        }
    }
}