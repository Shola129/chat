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
 *              required={"phone_number", "password"},
 *              @OA\Property(property="phone_number", type="string", example="+329029290424"),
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
//    private General $conn;
    private LogDTO $LogDTO;
    private LogMid $LogMid;
    private $conn;
    public function __construct(LogDTO $d, LogMid $m, PDO $db){
        $this->LogDTO=$d;
        $this->LogMid=$m;
        $this->conn=$db;
    }

    public function loginUser(){
        $phone_number = $this->LogMid->cleanData($this->LogDTO->phone_number);
        $passwaord  = $this->LogMid->verifyPwd($this->LogDTO->password);
        try{
            $sql=$this->conn->prepare("SELECT * FROM _userdata WHERE phone_number=:phone_number");
            $sql->bindParam(":phone_number", $phone_number, PDO::PARAM_STR);
            $sql->execute();
            if($sql->rowCount() > 0){
                $feh=$sql->fetchAll(PDO::FETCH_ASSOC);   
                foreach($feh as $row){
                    $pwd=$row['password'];
                    // echo $pwd;
                    // echo $passwaord;
                    $pwdver =password_verify($passwaord, $pwd);
                  if( $pwdver){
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
            else{
                echo json_encode(array("status"=>"failed", "response"=>"phone number not found please move to the register"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
        }
         catch(Exception $error){
            echo json_encode(array("status"=>"fail", "response"=>"something went wrong with your code"), JSON_PRETTY_PRINT).$error->getMessage();
        }
    }
}