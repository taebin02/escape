<!DOCTYPE html>
<html lang="ko">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>회원가입</title>
        <link rel="stylesheet" href="css/style.css">
        <script src="js/game.js" defer>

        </script>
    </head>
    <body>

        <div class = "container">
            <h1>회원가입</h1>

        <form action="join_process.php" method="post">
            <input type="text" name="uid" placeholder="아이디를 입력하세요" required><br>
            <input type="password" name="pw" placeholder="비밀번호를 입력하세요" required><br>
            <input type="text" name="nickname" placeholder="닉네임을 입력하세요" maxlength="20" required><br>
            <input type="submit" value="가입하기" class="btn">
        </form>

            <p> 이미 회원이라면 <a href="login.php">로그인</a>을 해주세요.</p>

        </div>

    </body>
</html>
        