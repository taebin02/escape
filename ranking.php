<?php 
include("./db_conn.php");
$query = "select * from game_records where is_cleared = 1 order by  clear_time_sec asc limit 10";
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
            echo $row["user_id"];
            ?>

        <?php $rank++; } ?>
        
</body>
</html>


