<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\EditUsNameDTO;
use Chat\app\Middleware\EditUsNameMid;
use Chat\app\DbConn;

/**
 *   @OA\Post(
 *      path="/edit_user_name_api",
 *      summary="This endpoint listen to uploading and editting of user_name",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"email", "new_user_name"},
 *              @OA\Property(property="email", type="string", example="example@gmail.com"),
 *              @OA\Property(property="new_user_name", type="string", example="DockDan12")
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

class EditUsName{
    private EditUsNameDTO $dto;
    private EditUsNameMid $mid;
    private $conn;

    public function __construct(EditUsNameDTO $d, EditUsNameMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function editUsName(){
        $email = $this->mid->cleanData($this->dto->email);
        $new_name = $this->mid->cleanData($this->dto->new_user_name);

        try{
            $sel=$this->conn->prepare("SELECT * FROM _userdata WHERE user_name=:user_name");
            $sel->bindParam(":user_name", $new_name, PDO::PARAM_STR);
            $sel->execute();
            if($sel->rowCount() > 0){
                echo json_encode(array("status"=>"failed", "response"=>"user name already exist"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
            else{
                $upd=$sel=$this->conn->prepare("UPDATE _userdata SET user_name=:user_name WHERE email=:email");
                $upd->bindParam(":user_name", $new_name, PDO::PARAM_STR);
                $upd->bindParam(":email", $email, PDO::PARAM_STR);
                $upd->execute();
                if($upd->rowCount() > 0){
                    $feh=$upd->fetchAll(PDO::FETCH_ASSOC);
                    foreach($feh as $value){
                        echo $value['user_name'];
                    echo json_encode(array("status"=>"success", "response"=>$us), JSON_PRETTY_PRINT);
                    http_response_code(200);
                    exit();
                    } 
                }
                else{
                    echo json_encode(array("status"=>"failed", "response"=>"email not found"), JSON_PRETTY_PRINT);
                    http_response_code(400);
                    exit();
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