<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\FriendsDTO;
use Chat\app\Middleware\FriendsMid;
use Chat\schema\DbConn;
/**
 *   @OA\Post(
 *      path="/friends_api",
 *      summary="This endpoint listen to adding friend and fetching out total amount of friends",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"user_name", "friend"},
 *              @OA\Property(property="user_name", type="string", example="Nelson Madela"),
 *              @OA\Property(property="friend", type="string", example="Shola Daniel")
 *          )
 *      ),
 *      @OA\Response(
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

class Friends{
    private FriendsDTO $dto;
    private FriendsMid $mid;
    private $conn;
    public function __construct(FriendsDTO $d, FriendsMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    } 
    
    public function friends(){
        $user_name = $this->mid->cleanData($this->dto->user_name);
        $friends = $this->mid->cleanData($this->dto->friend);
        try{
            $sel=$this->conn->prepare("SELECT * FROM _friendlist WHERE user_name=:user_name");
            $sel->bindParam(":user_name", $user_name, PDO::PARAM_STR);
            $sel->execute();
            if($sel->rowCount() > 0){
                $fch=$sel;
                $fch->fetchAll(PDO::FETCH_ASSOC);
                foreach($fch as $f){
                    $getFriend =$f['friend'];
                    echo json_encode(array($getFriend));
                    if($getFriend=$friends){
                        echo json_encode(array("status"=>"failed", "response"=>"Already add to friends"), JSON_PRETTY_PRINT);
                        http_response_code(400);
                        exit();
                    }
                }
            }
            else{
                $insert=$sel;
                $insert=$this->conn->prepare("INSERT INTO _friendlist(user_name, friend)VALUE(:user_name, :friend)");
                $insert->bindParam(":user_name", $user_name, PDO::PARAM_STR);
                $insert->bindParam(":friend", $friends, PDO::PARAM_STR);
                $insert->execute();
                if($insert->rowCount() > 0){
                    $searh=$insert;
                    $searh=$this->conn->prepare("SELECT * FROM _userdata WHERE user_name=:user_name");
                    $searh->bindParam(":user_name", $friends, PDO::PARAM_STR);
                    $searh->execute();
                    if($searh->rowCount() > 0){
                        $feh=$searh;
                        $feh->fetchAll(PDO::FETCH_ASSOC);
                        foreach($feh as $value){
                            echo json_encode(array("status"=>"success", "response"=>$value), JSON_PRETTY_PRINT);
                            http_response_code(200);
                            exit();
                        }
                    }
                }
            }
        }
        catch(PDOException $error){
            echo json_encode(array("status"=>"failed", "response"=>$error->getMessage()), JSON_PRETTY_PRINT);
        }

    }

}
?>