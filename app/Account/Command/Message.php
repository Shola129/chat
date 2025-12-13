<?php
namespace Chat\app\Account\Command;

use Chat\app\DTO\MessageDTO;
use Chat\app\Middleware\MessageMid;
use PDO;
use PDOException;
use OpenApi\Annotations as OA;
use Chat\schema\DbConn;
/**
 *  @OA\Post(
 *      path="/message_api",
 *      summary="This endpoint is use to save, send and receive message to user",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"sender_id", "message", "time", "receiver_id"},
 *              @OA\Property(property="sender_id", type="string", example="Femi456"),
 *              @OA\Property(property="message", type="string", example="hello"),
 *              @OA\Property(property="time", type="string", example="20:15"),
 *              @OA\Property(property="receiver_id", type="string", example="shola129")
 *          )
 *      ),
 *      @OA\Response(
 *          response=200,
 *          description="successful"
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

class Message{
    private MessageDTO $dto;
    private MessageMid $mid;
    private $conn;

    public function __construct(MessageDTO $d, MessageMid $m, PDO $db){
        $this->dto = $d;
        $this->mid = $m;
        $this->conn=$db;
    }

    public function message(){
        // $se =$this->mid->cleanData($this->dto->sender_id);
        // $re =$this->mid->cleanData($this->dto->receiver_id);
        $message = $this->mid->cleanData($this->dto->message);
        $time = $this->mid->cleanData($this->dto->time);
        $us = $this->mid->cleanData($this->dto->receiver_id);
        $se =$this->mid->cleanData($this->dto->sender_id);
        try{
             $insert=$this->conn->prepare("INSERT INTO _message(message, created_at, receiver_id, sender_id)VALUE( :message, :created_at, :receiver_id, :sender_id)");
             $insert->bindParam(":sender_id", $sender_id, PDO::PARAM_STR);
            //  $insert->bindParam(":receiver_id", $receiver_id, PDO::PARAM_STR);
             $insert->bindParam(":message", $message, PDO::PARAM_STR);
             $insert->bindParam(":created_at", $time, PDO::PARAM_STR);
             $insert->bindParam(":receiver_id", $us, PDO::PARAM_STR);
             $insert->bindParam(":sender_id", $se, PDO::PARAM_STR);
             $insert->execute();
             if($insert->rowCount() > 0){
                $sel=$this->conn->prepare("SELECT * FROM _message WHERE created_at=:created_at");
                $sel->bindParam(":created_at", $time, PDO::PARAM_STR);
                $sel->execute();
                if($sel->rowCount() >0){
                    $feh=$sel->fetchAll(PDO::FETCH_ASSOC);
                    foreach($feh as $get){
                      //  $hold = array('message'=>"$mess", "sender"=>"$se_phone", "receiver"=>"$re_phone");
                        echo json_encode(array("status"=>"success","response"=>$get), JSON_PRETTY_PRINT);
                        http_response_code(200);
                        exit();
                    }
               }
             }
             else{
                echo json_encode(array("status"=>"fail", "response"=>"something went wrong with your code"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
             }
        }
         catch(Exception $error){
            echo json_encode(array("status"=>"fail", "response"=>$error->getMessage()), JSON_PRETTY_PRINT);
        }       
    }
}
?>