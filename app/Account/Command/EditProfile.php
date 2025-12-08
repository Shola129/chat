<?php
namespace Chat\app\Account\Command;

use OpenApi\Annotations as OA;
use PDO;
use PDOException;
use Chat\app\DTO\EditProfileDTO;
use Chat\app\Middleware\EditProfileMid;
use Chat\schema\DbConn;
/**
 *   @OA\Post(
 *      path="/editProfile_api",
 *      summary="This endpoint listen to uploading and editting of profile",
 *      @OA\RequestBody(
 *          required=true,
 *          @OA\JsonContent(
 *              required={"file", "email"},
 *              @OA\Property(property="file", type="string", example="840558585843.png"),
 *              @OA\Property(property="email", type="string", example="example@gmail.com")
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

class EditProfile{
    private EditProfileDTO $dto;
    private EditProfileMid $mid;
    private $conn;
    public function __construct(EditProfileDTO $d, EditProfileMid $m, PDO $db){    
        $this->dto=$d;
        $this->mid=$m;
        $this->conn=$db;
    }

    public function editProfile(){
       $file= $this->mid->cleanData($this->dto->file);
        $email = $this->mid->cleanData($this->dto->email);
        try{
             //Validate uploaded file structure to avoid string offset errors
            if (!is_array($file) || !isset($file['size']) || !isset($file['tmp_name'])) {
                echo json_encode(array("status"=>"failed", "response"=>"invalid file upload data"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }

            $fileSize = $file['size'];
            $fileType = $file['type'] ?? '';
            $basename = basename($file['name'] ?? '');
            $ext = pathinfo($basename, PATHINFO_EXTENSION);
            $ext = strtolower($ext);
            $oldfile = $file['tmp_name'];
            $timestamp = time();
            $safeBase = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($basename, PATHINFO_FILENAME));
            $newFileName = $timestamp . '_' . ($safeBase ?: 'upload') . ($ext ? '.' . $ext : '');

            // Destination path for uploaded file
            $uploadDir = realpath(__DIR__ . '/../../public/uploads');
            if ($uploadDir === false) {
                $uploadDir = __DIR__ . '/../../public/uploads';
            }
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }
            $destination = rtrim($uploadDir, "\\/") . DIRECTORY_SEPARATOR . $newFileName;

            // verify user exists
            $sel = $this->conn->prepare("SELECT * FROM _userdata WHERE email=:email");
            $sel->bindParam(":email", $email, PDO::PARAM_STR);
            $sel->execute();
            if ($sel->rowCount() <= 0) {
                echo json_encode(array("status" => "failed", "response" => "email not found"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
            }

            // perform a safe move: prefer move_uploaded_file for real uploads, otherwise fallback to rename/copy
            $src = $oldfile;
            $moved = false;
            $debug = [
                'tmp' => $src,
                'is_uploaded' => is_string($src) ? (is_uploaded_file($src) ? 1 : 0) : 0,
                'tmp_exists' => is_string($src) ? (file_exists($src) ? 1 : 0) : 0,
                'destination' => $destination,
                'destination_writable' => is_writable(dirname($destination)) ? 1 : 0,
            ];

            if (is_string($src) && is_uploaded_file($src)) {
                $moved = @move_uploaded_file($src, $destination);
            } elseif (is_string($src) && file_exists($src)) {
                // fallback for simulated temp files
                $moved = @rename($src, $destination);
                if (!$moved) {
                    $moved = @copy($src, $destination);
                    if ($moved) {
                        @unlink($src);
                    }
                }
            }

            if (!$moved) {
                echo json_encode(array("status" => "failed", "response" => "could not move uploaded file", "debug" => $debug), JSON_PRETTY_PRINT);
                http_response_code(500);
                exit();
            }

            // update user's profile field with new filename
            $upd = $this->conn->prepare("UPDATE _userdata SET profile = :profile WHERE email = :email");
            $upd->bindParam(":profile", $newFileName, PDO::PARAM_STR);
            $upd->bindParam(":email", $email, PDO::PARAM_STR);
            $upd->execute();

            if ($upd->rowCount() > 0) {
                $f = $this->conn->prepare("SELECT profile FROM _userdata WHERE email = :email");
                $f->bindParam(":email", $email, PDO::PARAM_STR);
                $f->execute();
                $fel = $f->fetchAll(PDO::FETCH_ASSOC);
                $profile = $fel[0]['profile'] ?? null;
                echo json_encode(array("status" => "success", "response" => $profile), JSON_PRETTY_PRINT);
                http_response_code(200);
                exit();
            } else {
                echo json_encode(array("status" => "failed", "response" => "uploading failed"), JSON_PRETTY_PRINT);
                http_response_code(400);
                exit();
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