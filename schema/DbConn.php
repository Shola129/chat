<?php
namespace Chat\schema;
use PDO;
use PDOException;
class DbConn{
    private $host='localhost';
    private $user="test";
    private $password="TUGAuYJQpISbP@IJ";
    private  $dbname="talk";
    private $connection;

    public function __construct(){
      try{
        $dns="mysql:host={$this->host};dbname={$this->dbname}";
        $this->connection=new PDO($dns, $this->user, $this->password);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "success";
      }
      catch(PDOException $e){
        echo "Connection failed".$e->getMessage();
        exit();
      }
    }
    public function getConnection(){
     return $this->connection;
    }
}