<?php 
include("./db_conn.php");
$query = "select * from game_records where is_cleared = 1 order by  clear_time_sec asc limit 10"; // 클리어한 기록을 걸린 시간 짧은순으로 10개 가져오기 (순위목록)
$result = mysqli_query($conn, $query);
$rank = 1;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>랭킹 보드</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
        <h1>랭킹</h1>
        <?php 
        while($row = mysqli_fetch_array($result)){ 
            echo $rank."위<br>";
            echo $row["clear_time_sec"]."초<br>";
            echo $row["hint_used_count"]."회<br>";
            echo $row["wrong_count"]."회<br>";
            //기록표에는 회원번호만 있고 닉네임이 없어서
            // 회원번호로 user 표에서 닉네임 을 찾아온다.
            $user_id = $row["user_id"];
            $user_query = "select * from users where id = $user_id"; //회원표를 보는 쿼리문
            $user_result = mysqli_query($conn, $user_query);
            $user_row = mysqli_fetch_array($user_result); //회원 한줄 (가로줄) 꺼내기
            echo $user_row["nickname"]."<br>"; // 숫자 대신 닉네임 출력
            $rank++; } ?>
        
</body>
</html>


