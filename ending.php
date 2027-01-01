<?php
session_start();

 if(!isset($_SESSION['user_id']) || ($_SESSION['user_id']) == ""){
        header("Location:login.php");
        exit;
    }
    
    $clear_time_sec = time() - $_SESSION["start_time"];
    include("./db_conn.php");
    $user_id = $_SESSION["user_id"];
    $hint_used_count = $_SESSION["hint_used_count"];
    $wrong_count = $_SESSION["wrong_count"];
    // 새로고침해도 기록이 중복 저장되지 않게, 저장한뒤 세션의 표시를 남긴다.
    if(!isset($_SESSION["record_saved"])){
    $query = "insert into game_records ( user_id, clear_time_sec, hint_used_count, wrong_count, is_cleared) values($user_id, $clear_time_sec, $hint_used_count, $wrong_count, 1)";
    $result = mysqli_query($conn, $query);
    $_SESSION["record_saved"] = 1;
    }

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>탈출 성공</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>탈출 성공!</h1>
        <p>걸린 시간: <?php echo $clear_time_sec; ?>초</p>
        <p>힌트 횟수: <?php echo $hint_used_count; ?>회</p>
        <p>오답 횟수: <?php echo $wrong_count; ?>회</p>
        <p><?php echo $_SESSION["nickname"]; ?>님, 탈출 성공!</p>
        <a href="ranking.php">랭킹 보기</a>
        <a href="index.php">다시 하기</a>
    </div>
</body>
</html>
