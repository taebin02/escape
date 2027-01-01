<?php
session_start();

if(isset($_SESSION['nickname'])){
    $nickname = htmlspecialchars($_SESSION['nickname']);
}
else{
    $nickname = "신입사원";
}

if(isset($_GET['room_no'])){
    $room_no = intval($_GET['room_no']);
}
else{
    $room_no = 0;
}

if(isset($_SESSION['start_time'])){
    $sec = time() - $_SESSION['start_time'];
}
else{
    $sec = 0;
}
include("./db_conn.php");
$query = "select * from rooms_questions where stage_number = $room_no";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);

?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>사회초년생 탈출</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/game.js" defer></script>
</head>

<?php echo "<body class='room$room_no'>"; ?>
<div class="timer" id="timer"></div>
<script>
    let sec = <?php echo $sec; ?>;

    function showTime(){
        let m = parseInt(sec / 60);
        let s = sec % 60;

        if(m < 10){
            m = "0" + m;
        }
        if(s < 10){
            s = "0" + s;
        }

        document.getElementById("timer").innerHTML = m + " : " + s;

        sec = sec + 1;
    }

    showTime();
    setInterval(showTime, 1000);
</script>

<?php if($room_no == 0){ ?>

    
    <div class="office">
        <img src="images/office.jpg?v=11" alt="밤의 사무실">
        <?php echo "<div class='noffice'>$nickname</div>"; ?>
        <a class="item" href="room.php?room_no=1" title="모니터"   style="left:31%; top:37%; width:18%; height:27%"></a>
        <a class="item" href="room.php?room_no=2" title="서류함"   style="left:53%; top:47%; width:17%; height:19%"></a>
        <a class="item" href="room.php?room_no=3" title="포스트잇" style="left:2%;  top:16%; width:22%; height:28%"></a>
        <a class="item" href="room.php?room_no=4" title="달력"     style="left:54%; top:11%; width:15%; height:29%"></a>
        <a class="item" href="room.php?room_no=5" title="출입문"   style="left:71%; top:21%; width:28%; height:59%"></a>
    </div>

<?php }else{ ?>
    <?php
    if($room_no == 2){
        echo "<div class='nroom'>$nickname</div>";
    }
    ?>
    <div class="question-card">
        <p class="question"><?= $row["content"]?></p>

        <form action="check_answer.php" method="post">
            <?php echo "<input type='hidden' name='room_no' value='$room_no'>"; ?>
            <input type="text" name="user_answer" placeholder="정답 입력" required><br>
            <input type="submit" value="제출하기" class="btn">
        </form>

        <button type="button" class="hint-btn" onClick="toggleHint()">힌트 보기</button>
        <div class="hint-box" id="hint-box"><?= $row["hint"]?></div>
        

        <p><a href="room.php">사무실로 돌아가기</a></p>
    </div>

<?php } ?>

</body>
</html>