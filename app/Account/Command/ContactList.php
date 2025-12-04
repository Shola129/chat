<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\ContactListDTO;
use Chat\app\Middleware\ContactListMid;

/**
 *   @OA\Post(
 *      path="/contactList_api",
 *      summary="This endpoint listen to adding friend and fetching out total amount of friends",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"name_of_friend", "user_name"},
 *              @OA\Property(property="name_of_friend", type="string", example="John Don"),
 *              @OA\Property(property="user_name", type="string", example="Joel Goaln")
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

    public function __construct(ContactListDTO $d, ContactListMid $m){
        $this->dto = $d;
        $this->mid = $m;
    } 

    public function addFriend(){
        $user_name = $this->mid->cleanData($this->dto->user_name);
        $user_name_to_add = $this->mid->cleanData($this->dto->user_name_to_add);
        try{
            include($_SERVER['DoCUMENT_ROOT'].'/Schema/index.php');
            $insert = $connector;
            $insert ->prepare("INSERT INTO Friends(user_name, user_name_to_add)VALUE(:user_name, :user_name_to_add)");
            $pdo = PDO::PARAM_STR;
            $insert->bindParam(":user_name", $user_name, $pdo);
            $insert->bindParam(":user_name_to_add", $user_name_to_add, $pdo);
            $insert->execute();
            if($insert){
                $sel = $insert; 
                $sel->prepare("SELECT * FROM Friends WHERE user_name_to_add=:user_name_to_add");
                $sel->bindParam(":user_name_to_add", $user_name_to_add, $pdo);
                $sel->execute();
                if($sel){
                    $feh=$sel;
                    $feh->fetchAll(PDO::FETCH_ASSOC);
                    $friends=$feh['user_name_to_add'];
                    echo json_encode(array("status"=>"success", "response"=>"$friends"), JSON_PRETTY_PRINT);
                    http_response_code(200);
                    exit();
                }
            }
            else{
                echo json_encode(array("status"=>"fail", "response"=>"something is wrong"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }
        }
        catch(Exception $error){
            echo json_encode(array("status"=>"fail", "response"=>"something went wrong with your code"), JSON_PRETTY_PRINT).$error->getMessage();
        }
    }
}
?>