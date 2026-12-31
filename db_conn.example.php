<?php
    
    $conn = mysqli_connect('localhost', 'root','');
    if (!$conn) { //데이터 연결 실패 시 나오는 문구 
    die('DB 접속 실패: ' . mysqli_connect_error());
    }
    mysqli_select_db($conn, 'temp_db');
    mysqli_set_charset($conn,'utf8mb4');

?>

