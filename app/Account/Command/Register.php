<?php
namespace Chat\app\Account\Command;

use Chat\app\DTO\RegDTO;
use Chat\app\Middleware\RegMid;
use PDO;
use OpenApi\Annotations as OA;
use PDOException;
use Chat\schema\DbConn;
/**
 *  @OA\Post(
 *      path="/register_api",
 *      summary="This endpoint is used to register user",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"full_name", "phone_number", "password", "email"},
 *              @OA\Property(property="full_name", type="string", example="John Doen"),
 *              @OA\Property(property="phone_number", type="string", example="+329029290424"),
 *              @OA\Property(property="password", type="string", example="doen12345"),
 *              @OA\Property(property="email", type="string", example="johnDoen01@gmail.com")
 *          )
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="successful"
 *      ),
 *      @OA\Response(
 *          response=500,
 *          description="internal server error"
 *      ),
 *      @OA\Response(
 *          response=400,
 *          description="bad request"
 *      )
 *  )
 */

class Register{
    private RegDTO $dto;
    private RegMid $mid;
    private $conn;
    public function __construct(RegDTO $d , RegMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function registerUser(){
        $full_name = $this->mid->cleanData($this->dto->full_name);
        $email = $this->mid->cleanData($this->dto->email);
        $phone_number = $this->mid->cleanData($this->dto->phone_number);
        $password = $this->mid->verfiyPwd($this->dto->password);
        $user_name = $this->mid->genUserName($this->dto->email);
        $profile = $this->mid->cleanData($this->dto->profile);
        try{
            $sql=$this->conn->prepare("SELECT * FROM _userdata WHERE phone_number=:phone_number");
            $sql->bindParam(":phone_number", $phone_number, PDO::PARAM_STR);
            $sql->execute();
            if($sql->rowCount() > 0){
                echo json_encode(array("status"=>"failed", "response"=>"number already exist, go and login"), JSON_PRETTY_PRINT);
                http_response_code(404);
                exit();
            }
            elseif($sql->rowCount() < 1){
                $chkEmail=$this->conn->prepare("SELECT * FROM _userdata WHERE email=:email");
                $chkEmail->bindParam(":email", $email, PDO::PARAM_STR);
                $chkEmail->execute();
                if($chkEmail->rowCount() > 0){
                    echo json_encode(array("status"=>"failed", "reponse"=>"email already exist"), JSON_PRETTY_PRINT);
                    http_response_code(404);
                    exit();
                }
                else{
                    // $insert=$connector;
                    $insert=$this->conn->prepare("INSERT INTO _userdata(phone_number, email, full_name, password, user_name, profile)VALUE(:phone_number, :email, :full_name, :password, :user_name, :profile)");
                    $insert->bindParam(":phone_number", $phone_number, PDO::PARAM_STR);
                    $insert->bindParam(":email", $email, PDO::PARAM_STR);
                    $insert->bindParam(":full_name", $full_name, PDO::PARAM_STR);
                    $insert->bindParam(":password", $password, PDO::PARAM_STR);
                    $insert->bindParam(":user_name", $user_name, PDO::PARAM_STR);
                    $insert->bindParam(":profile", $profile, PDO::PARAM_STR);
                    $insert->execute();
                    if($insert){
                        echo json_encode(array("status"=>"success", "response"=>"account created successfully"), JSON_PRETTY_PRINT);
                        http_response_code(200);
                        exit();
                    }
               }
            }
        }
        catch(Exception $error){
            echo json_encode(array("status"=>"fail", "response"=>"something went wrong with your code"), JSON_PRETTY_PRINT).$error->getMessage();
        }
    }
}
?>