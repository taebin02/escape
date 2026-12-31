<!DOCTYPE html>
<html lang="ko">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>로그인</title>
        <link rel="stylesheet" href="css/style.css">
        <script src="js/game.js" defer>

        </script>
    </head>
    <body>

        <div class = "container">
            <h1>로그인</h1>

            <form action="login_process.php" method="post">
                <input type="text" name="uid" placeholder="아이디" required><br>
                <input type="password" name="pw" placeholder="비밀번호" required><br>
                <input type="submit" value="로그인" class = "btn">
            </form>

            <p> 아직 회원이 아니라면 <a href="join.php">회원가입</a>을 해주세요.</p>

        </div>

    </body>
</html>
        