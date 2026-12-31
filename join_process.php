<?php
$uid = $_POST["uid"];
$pw = $_POST["pw"];
$nickname = $_POST["nickname"];

if(!isset($nickname) || ($nickname) == "" || ($uid) == "" || ($pw) == ""){
        header("Location:join.php");
        exit;
    }
include("./db_conn.php");
$query = "insert into users (uid, pw, nickname) values('$uid', '$pw', '$nickname')";
$result = mysqli_query($conn, $query);


if($result){
    header("Location:./login.php");
    exit;
}else{
    header("Location:./join.php");
    exit;
}
?>
