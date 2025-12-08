<?php
namespace Chat\app\Account\Query;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\LogDTO;
use Chat\app\Middleware\LogMid;
use Chat\schema\DbConn;
/**
 *  @OA\Post(
 *      path="/login_api",
 *      summary="This endpoint is used to login user",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"data", "password"},
 *              @OA\Property(property="data", type="string", example="example@gmail.com"),
 *              @OA\Property(property="password", type="string", example="doen12345")
 *          )
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="successful"
 *      ),
 *      @oA\Response(
 *          response=400,
 *          description="bad request"
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="internal server error"
 *      )
 *  )
 */

class Login{
    private LogDTO $LogDTO;
    private LogMid $LogMid;
    private $conn;

    public function __construct(LogDTO $d, LogMid $m, PDO $db){
        $this->LogDTO=$d;
        $this->LogMid=$m;
        $this->conn=$db;
    }


    public function loginUser(){
        $data = $this->LogMid->cleanData($this->LogDTO->data);
        $passwaord  = $this->LogMid->verifyPwd($this->LogDTO->password);
        
        try{
            $sql=$this->conn->prepare("SELECT * FROM _userdata WHERE phone_number=:phone_number");
            $sql->bindParam(":phone_number", $data, PDO::PARAM_STR);
            $sql->execute();
            
        if($sql->rowCount() > 0){
                $feh=$sql->fetchAll(PDO::FETCH_ASSOC);   
                foreach($feh as $row){
                    $pwd=$row['password'];
                    // $pwdver =password_verify($passwaord, $pwd);
                    // echo $pwd;
                    // echo "<br />";
                    // echo $passwaord;
                   if($pwd == $passwaord){
                      echo json_encode(array("status"=>"success", "response"=>$row), JSON_PRETTY_PRINT);
                     http_response_code(200);
                     exit();
                   }
                     else{
                             echo json_encode(array("status"=>"failed", "response"=>"incorrect password"), JSON_PRETTY_PRINT);
                             http_response_code(400);
                             exit();
                     }
            }
        }
         elseif($sql->rowCount()<1){
                $mail=$sql;
                $mail=$this->conn->prepare("SELECT * FROM _userdata WHERE email=:email");
                $mail->bindParam(":email", $data, PDO::PARAM_STR);
                $mail->execute();
                if($mail->rowCount()> 0){
                      $f=$mail->fetchAll(PDO::FETCH_ASSOC);   
                        foreach($f as $r){
                             $getpwd=$r['password'];
                            // $pwdVerify =password_verify($passwaord, $getpwd);
                         if($getpwd==$passwaord){
                             echo json_encode(array("status"=>"success", "response"=>$r), JSON_PRETTY_PRINT);
                             http_response_code(200);
                             exit();
                         }
                             else{
                                     echo json_encode(array("status"=>"failed", "response"=>"incorrect password"), JSON_PRETTY_PRINT);
                                     http_response_code(400);
                                     exit();
                             }
                    }
                        }
                        else{
                                echo json_encode(array("status"=>"failed", "response"=>"phone number or email not found"), JSON_PRETTY_PRINT);
                                http_response_code(400);
                                exit();
                        }
                    }
             }
         catch(Exception $error){
            echo json_encode(array("status"=>"fail", "response"=>$error->getMessage()), JSON_PRETTY_PRINT);
        }
    }
}