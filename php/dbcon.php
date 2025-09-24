<?php
$server = "mysql:host=localhost;dbname=care";
$user ="root";
$pass = "" ;
try {
    $pdo = new PDO($server , $user , $pass);
    // echo "<script>alert ('connected')</script>";
}
catch (Exception $e) {
    echo $e->getMessage();
}
?>