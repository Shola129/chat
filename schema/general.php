<?php
 $host="localhost";
 $name="text";
 $pwd="TUGAuYJQpISbP@IJ";
 $dbname ="talk";
 try{
     $all="mysql:host=$host; dbname=$dbname";
     $alltoge=new PDO($all, $name, $pwd);
     $alltoge->setAttribute(PDO::ERRMODE_EXCEPTION, PDO::ATTR_ERRMODE);
     $SetTb="CREATE TABLE  _User_comment(id INT PRIMARY KEY AUTO_INCREMENT, 
        _name1 VARCHAR(255),
        _email VARCHAR(255),
         _comment VARCHAR(255)
      )";
      $alltoge ->exec($SetTb);
      echo "success!!";
 }
 catch(PDOException $x){
    echo $x ->getMessage();
 }
 ?>