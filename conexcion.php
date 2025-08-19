<?php


function connection(){

//metodo
$connect = mysqli_connect("localhost", "root", "root", "persona");

mysqli_select_db($connect, $db);

return $connect;

}




?>