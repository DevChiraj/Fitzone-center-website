<?php
include("connecton.php");
if(isset($_GET['deleteid'])){
    $User_ID=$_GET['deleteid'];

    $SQL="DELETE FROM `user` WHERE User_ID=$User_ID";
    $result1=mysqli_query($conn,$SQL);
    if($result1){
    header('location:admin.php');
}else{
    die(mysqli_error($_conn));
}
}
?>
