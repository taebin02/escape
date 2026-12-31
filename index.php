<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ko">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>사회초년생 탈출</title>
        <link rel="stylesheet" href="css/style.css">
        <script src="js/game.js" defer>

        </script>
    </head>
    <body>

        <div class="container" >
            <h1>사회초년생 탈출</h1>
            <?php if(isset($_SESSION['nickname'])){ ?>
            <p><?= htmlspecialchars($_SESSION['nickname']) ?> 님, 환영합니다!</p>
            <?php } ?>
            <p class="story">첫 출근 날, 아무 말도 못 알아듣겠다.</p>
               <p class="story"> "기안 올리고 전결 받아 오세요." …네?</p>            
            <a href = "start.php" class = "btn">게임시작</a>
        </div>

       

    </body>
</html>
        