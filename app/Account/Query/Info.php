<?php
namespace Chat\app\Account\Query;

use PDO;
use PDOException;
use OpenApi\Annotations;
use Chat\app\DTO\InfoDTO;
use Chat\app\Middleware\InfoMid;
use Chat\schema\DbConn;

/**
 *  @OA\Post(
 *      path="/get_all_info_api",
 *      summary="This endpoint is used to get all visible detail about a user",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"user_name"},
 *              @OA\Property(property="user_name", type="string", example="Shola123")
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

class Info{
    private InfoDTO $dto;
    private InfoMid $mid;
    private $conn;

    public function __construct(InfoDTO $d, InfoMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function info(){
        $user_name = $this->mid->cleanData($this->dto->user_name);
        try{
            $sel=$this->conn->prepare("SELECT * FROM _userdata WHERE user_name=:user_name");
            $sel->bindParam(":user_name", $user_name, PDO::PARAM_STR);
            $sel->execute();
            if($sel->rowCount() >0){
                $feh=$sel->fetchAll(PDO::FETCH_ASSOC);
                foreach($feh as $data){
                    echo json_encode(array("status"=>"success", "response"=>$data), JSON_PRETTY_PRINT);
                    http_response_code(200);
                    exit();
                }
            }
            else{
                echo json_encode(array("status"=>"failed", "reponse"=>"user name not found"), JSON_PRETTY_PRINT);
            }
        }
         catch(Exeception $error){
            echo json_encode(array("status"=>"fail", "response"=>"something went wrong with your code"), JSON_PRETTY_PRINT).$error->getMessage();
        }
    }

}

?>