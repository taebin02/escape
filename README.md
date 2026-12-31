# escape
공통 이름 규칙

폼에서 보내는 이름

- 닉네임: nickname
- 정답: user_answer
- 방 번호: room_no

주소로 보내는 이름

- 방 번호: room.php?room_no=1처럼 room_no로 통일

세션 이름

- 닉네임: $_SESSION['nickname']
- 플레이어 번호: $_SESSION['user_id']
- 현재 방: $_SESSION['current_room']
- 시작 시각: $_SESSION['start_time']
- 힌트 횟수: $_SESSION['hint_used_count']
- 오답 횟수: $_SESSION['wrong_count']

PHP 변수 이름

- DB 연결: $conn
- 닉네임: $nickname
- 방 번호: $room_no
- 정답 입력값: $user_answer
- 쿼리문: $query
- 쿼리 결과: $result
- DB에서 꺼낸 한 줄: $row

DB 이름·표·칸

- DB 이름: escape_db (팀 확정 필요)
- 표: users, rooms_questions, game_records
- 칸 이름은 기획서 표 그대로 사용하고 임의로 바꾸지 않기

파일 이름

- 지금 있는 파일 이름 그대로 사용
- DB 접속 파일: db_conn.php (push 금지), 양식은 db_conn.example.php
- 새 파일 만들면 단톡방에 먼저 알리기

화면 이름 (CSS·JS)

- 전체 감싸는 틀: container
- 문제 카드: question-card
- 버튼: btn
- 힌트 영역: hint-box, 힌트 버튼: hint-btn
- 타이머 표시: timer
폼에서 보내는 이름 추가

- 아이디: uid
- 비밀번호: pw
- 최종 비밀번호 입력: final_password

PHP 변수 이름 추가

- 아이디: $uid
- 비밀번호: $pw
- 최종 비밀번호 입력값: $final_password
- 걸린 시간: $clear_time_sec

DB 칸 이름 확정

- users: id, uid, pw, nickname, created_at
- rooms_questions: id, room_number, title, content, answer_text, digit, hint, term_explanation
- game_records: id, user_id, clear_time_sec, hint_used_count, wrong_count, is_cleared, current_room, started_at, finished_at

파일 이름 추가

- join.php, join_process.php, login.php, login_process.php, logout.php

## 역할별 담당 파일

### 조장
- `join_process.php`
- `login_process.php`
- `start.php`
- `ending.php`
- `ranking.php`
- `logout.php`
- Git 관리, 통합

### 화면 담당
- `index.php`
- `join.php`
- `login.php`
- `css/style.css`
- `js/game.js`
- 화면, 디자인, 타이머

### DB 담당
- `schema.sql`
- `db_conn.example.php`
- `users`, `rooms_questions`, `game_records` 테이블
- 문제 데이터

### 로직 담당
- `room.php`
- `check_answer.php`
- 문제 표시, 정답 검증, 로그인 검사

### 게임 흐름
회원가입 → 로그인 → 게임 시작 → 방 1~4 → 엔딩 → 랭킹

> `db_conn.php`는 각자 만들고 push하지 않기

브랜치 이름

- 화면: feature/frontend
- DB: feature/db
- 로직: feature/logic
- 조장: feature/leader