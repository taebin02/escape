<?php
session_start();
$uid = $_POST["uid"];
$pw = $_POST["pw"];

if(($uid) == "" || ($pw) == ""){
        header("Location:login.php");
        exit;
    }
include("./db_conn.php");
$query = "select * from users where uid = '$uid'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);

if($row['uid'] == $uid){
    if($row['pw'] == $pw){
        $_SESSION["nickname"] = $row["nickname"]; //세션 저장하고 이동
        $_SESSION["user_id"] = $row["id"];
        echo "<script>location.replace('./index.php');</script>";
    }else{ //비밀번호 틀릴경우
        echo "<script>alert('[인증실패] 비밀번호가 올바르지 않습니다.');
        location.replace('./login.php');</script>";
    }
    }else{ // 아이디 존재 하지않는경우
        echo "<script>alert('[인증실패] 아이디가 존재하지 않거나 올바르지 않습니다.');
        location.replace('./login.php');</script>";

    }
    



 ?>
