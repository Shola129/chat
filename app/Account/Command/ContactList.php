<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\ContactListDTO;
use Chat\app\Middleware\ContactListMid;
use Chat\schema\DbConn;
/**
 *   @OA\Post(
 *      path="/contactList_api",
 *      summary="This endpoint listen to adding friend and fetching out total amount of friends",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={ "user_name","friends"},
 *              @OA\Property(property="user_name", type="string", example="Joel Goaln"),
 *              @OA\Property(property="friends", type="string", example="John Don")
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
class ContactList{
    private ContactListDTO $dto;
    private ContactListMid $mid;
    private $conn;
    public function __construct(ContactListDTO $d, ContactListMid $m, PDO $db){
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    } 

    public function contactList(){
        $user_name = $this->mid->cleanData($this->dto->user_name);
        $friends = $this->mid->cleanData($this->dto->friends);
       
        try{
            $sel=$this->conn->prepare("SELECT friend FROM _friends WHERE friend=:friend");
            $sel->bindParam(":friend", $friends, PDO::PARAM_STR);
            $sel->execute();
            if($sel->rowCount() < 0){
                $insert=$sel;
                $insert=$this->conn->prepare("INSERT INTO _friends(user_name, friend)VALUES(:user_name, :friend)");
                $insert->bindParam(":user_name", $user_name, PDO::PARAM_STR);
                $insert->bindParam(":friend", $friends, PDO::PARAM_STR);
                $insert->execute();
            }
            else{
               
            }
        }
        catch(PDOException $error){
            echo json_encode(array("status"=>"fail", "response"=>"something went wrong with your code"), JSON_PRETTY_PRINT).$error->getMessage();
        }
    }
}
?>