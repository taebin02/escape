<?php
    
    $DB_escape = mysqli_connect('localhost', 'root','');
    if (!$DB_escape) {
    die('DB 접속 실패: ' . mysqli_connect_error());
    }
    mysqli_select_db($DB_escape, 'temp_db');
    mysqli_set_charset($DB_escape,'utf8mb4');

?>
