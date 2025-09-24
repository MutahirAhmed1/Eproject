<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("php/dbcon.php");
$userName = $userEmail = $userPassword =  "";
$userNameErr = $userEmailErr = $userPasswordErr = "" ;

if(isset($_POST['addUser'])) {
    $userName = $_POST['userName'];
    $userEmail = $_POST['userEmail'];
    $userPassword = $_POST['userPassword']; 
    $role = $_POST['role'];    
    if(empty($userName)){
        $userNameErr = "Name Field Is Required";
    }
    if(empty($userEmail)){
        $userEmailErr = "Email Field Is Required" ; 
    }
    else{
         $query = $pdo->prepare("select * from users where email = :uEmail");
         $query->bindParam('uEmail',$userEmail);
         $query->execute();
         $user = $query->fetch(PDO::FETCH_ASSOC);
         // print_r($user);
         // die();
         if($user){
            $userEmailErr ="Email Already Exists";
         }
    }
    if(empty($userPassword)){
        $userPasswordErr = "Password Field Is Required";
    }
    if (empty($userNameErr) && empty($userEmailErr) && empty($userPasswordErr)){
        $query = $pdo->prepare("insert into users (name , email , password, role) values (:uName , :uEmail , :uPassword, :uRole)
        ");
         $query->bindParam('uName', $userName);
         $query->bindParam('uEmail', $userEmail);
         $query->bindParam('uPassword' , $userPassword);
         $query->bindParam('uRole' , $role);
         $query->execute();
         echo "<script>alert('record added');location.assign('manageUser.php')</script>";

    }
}
//update user 
if(isset($_POST['updateUser'])){
    $userName = $_POST['userName'];
    $userPassword = $_POST['userPassword'];
    $userEmail = $_POST['userEmail'];
    $userId = $_GET['userId'];
    $query = $pdo->prepare("update users set name = :uName , email = :uEmail , password = :uPassword where id = :uId");
    $query->bindParam('uName',$userName);
    $query->bindParam('uEmail',$userEmail);
    $query->bindParam('uPassword', $userPassword);
    $query->bindParam('uId', $userId);
    $query->execute();
    echo "<script>alert('record updated');location.asign('editUser.php')</script>";
}
// delete 
if(isset($_GET['ID'])){
    $uId = $_GET['ID'];
    // echo $uId;
    // die();
    $query = $pdo->prepare("DELETE  FROM users WHERE id = :uId");
    $query->bindParam('uId',$uId);
    $query->execute();
    echo "<script>alert('Record deleted'); location.assign('manageUser.php')</script>";
} 
 
// ADD CITIES

if (isset($_POST['add_city'])) {
    $city = trim($_POST['city']);

    if (!empty($city)) {
        // Check if city already exists
        $check = $pdo->prepare("SELECT * FROM cities WHERE name = ?");
        $check->execute([$city]);

        if ($check->rowCount() > 0) {
            echo "<script>alert('City already exists!');</script>";
        } else {
            // Insert new city
            $stmt = $pdo->prepare("INSERT INTO cities (name) VALUES (?)");
            if ($stmt->execute([$city])) {
                echo "<script>alert('City added successfully!'); window.location='viewCity.php';</script>";
            } else {
                echo "<script>alert('Error adding city');</script>";
            }
        }
    }
}
//ADD DOCTOR



?>