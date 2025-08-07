<?php
include("classes/User.php");

$User = new User("localhost", "root", "", "authoop58");
var_dump($User->getAll());
var_dump($User->getById(id:1));
$User->connect();

echo "belajar";

?>
