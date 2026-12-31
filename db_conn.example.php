<?php
    
    $DB_escape = mysqli_connect('localhost', 'root','');
    mysqli_select_db($DB_escape, 'temp_db');
    mysqli_set_charset($DB_escape,'utf8mb4');

?>
