<?php

define("HOST","localhost");
define("USER","root");
define("PASS","");
define("DBNAME","budget_app");

   
$con = mysqli_connect(HOST,USER,PASS,DBNAME);

if(!$con){
    die("DB Connection Failed!");
}else{
  //  echo " Successfully ";
}
    

?>