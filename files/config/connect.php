<?php 
$connect = mysqli_connect('MySQL-8.4','root','','crud');

if(!$connect){
    die('Ошибка подключение к БД  '. mysqli_connect_error());
}
?>