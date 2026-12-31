
<?php
    session_start();
    $nickname = $_POST["nickname"];
    
    if(!isset($nickname) || ($nickname) == ""){
        header("Location:index.php");
        exit;
    }
    $_SESSION["nickname"] = $nickname;
    $_SESSION["start_time"] = time();
    $_SESSION["current_room"] = 1;
    $_SESSION["hint_used_count"] = 0;
    $_SESSION["wrong_count"] = 0;
    
    
        header("Location:room.php?room_no=1");
        exit;
    
    

?>