<?php
    
    $conn = mysqli_connect('localhost', 'root','');
    if (!$$conn) {
    die('DB 접속 실패: ' . mysqli_connect_error());
    }
    mysqli_select_db($conn, 'temp_db');
    mysqli_set_charset($conn,'utf8mb4');

?>
