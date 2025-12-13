<?php
namespace Chat\app\Account\Query;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\GetContactDTO;
use Chat\app\Middleware\GetContactMid;
use Chat\schema\DbConn;
/**
 *  @OA\Post(
 *      path="/getContact_api",
 *      summary="This endpoint returns all the available user name",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"user_name"},
 *              @OA\Property(property="user_name", type="string", example="fin123")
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

class GetContact{
    private GetContactDTO $dto;
    private GetContactMid $mid;
    private $conn;
    public function __construct(GetContactDTO $d, GetContactMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function getContact(){
        $username = $this->mid->cleanData($this->dto->user_name);
        try{
            $checkUserName=$this->conn->prepare("SELECT * FROM _userdata WHERE user_name LIKE :user_name");
            $ch= "%$username%";
            $checkUserName->bindParam(":user_name", $ch);
            $checkUserName->execute();
            if($checkUserName->rowCount() > 0){
                $fch=$checkUserName->fetchAll(PDO::FETCH_ASSOC);
              foreach($fch as $value){
                 $dis = $value['user_name'];
                 echo json_encode(array("status"=>"success", "response"=>$dis), JSON_PRETTY_PRINT);
                 http_response_code(200);
                 exit();
              }
            }
            else{
                echo json_encode(array("status"=>"fail", "reponse"=>"user name not found"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
        }
        catch(Exeception $error){
            echo json_encode(array("status"=>"fail", "response"=>"something went wrong with your code"), JSON_PRETTY_PRINT).$error->getMessage();
        }
    }
}
?>