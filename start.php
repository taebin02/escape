/*메인화면에서 보낸 닉네임 받기
세션시작해서 닉네임 ,현재 방번호, 시작시각을 세션에 저장하기
방1화면(room.php?no=1)으로 이동하기*/
<?php
    session_start();
    $nickname = $_POST["nickname"];
    if(isset($_SESSION['nickname']) || $_SESSION['nickname'] == ""){
        echo("접근권한 없음");
        header();
    }else{}
?>