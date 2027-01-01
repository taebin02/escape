
<?php
    session_start();
    
    if(!isset($_SESSION['user_id']) || ($_SESSION['user_id']) == ""){
        header("Location:login.php");
        exit;
    }
    
    $_SESSION["start_time"] = time();
    $_SESSION["current_room"] = 1;
    $_SESSION["hint_used_count"] = 0;
    $_SESSION["wrong_count"] = 0;
    unset($_SESSION["record_saved"]); // 새 게임이므로 이전 저장 표시 지우기
    
    
        header("Location:room.php?room_no=0");
        exit;
    
    

?>