

CREATE DATABASE IF NOT EXISTS temp_db
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE temp_db;

DROP TABLE IF EXISTS game_records;
DROP TABLE IF EXISTS rooms_questions;
DROP TABLE IF EXISTS users;

create table users (
uid varchar(20), -- 유저id
pw varchar(20), -- 비밀번호
id int AUTO_INCREMENT PRIMARY KEY, -- db에서 쓰는 번호
nickname varchar(20), -- 닉네임
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 

);

create table rooms_questions (
id int AUTO_INCREMENT PRIMARY KEY,
room_number int, -- 방번호
stage_number int, -- 스테이지번호
title varchar(200), -- 문제제목
content varchar(200), -- 문제내용
answer_text varchar(200), -- 문제정답

hint varchar(200), -- 힌트
term_explanation varchar(200),  -- 용어설명
final_answer varchar(20)



);

create table game_records (
id int PRIMARY KEY AUTO_INCREMENT,
user_id int,
clear_time_sec int,
hint_used_count int DEFAULT 0,
wrong_count int DEFAULT 0,
is_cleared int DEFAULT 0,
current_room int,
started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

finished_at TIMESTAMP NULL,
FOREIGN KEY (user_id) REFERENCES users(id)
);



INSERT INTO rooms_questions
  (room_number, stage_number, title, content, hint,  term_explanation, answer_text, final_answer)
VALUES
  (1, 1, '업무용 모니터 우측 하단의 메일 아이콘 주변', 
   '참고용으로만 공유하며 회신이 필요 없는 메일에 붙는 3글자 약어는?',
   'For Your Information의 약자입니다.',
   'FYI는 즉시 액션이 필요 없는 정보 공유용 표시입니다.',
   'FYI', 'F'),
  (1, 2, '팀장 자리 옆 서류 트레이 안쪽', 
   '지출·계약 승인을 요청하기 위해 올리는 결재 안건 용어는?',
   '한자어 2글자이며 품의서로 자주 쓰입니다.',
   '품의는 비용 집행이나 계약 등의 승인을 구하는 절차입니다.',
   '품의', 'Y'),
  (1, 3, '회의실 유리벽에 붙은 포스트잇 더미', 
   '팀 간 방향과 진행 상황을 맞추는 짧은 정렬 회의를 뜻하는 외래어는?',
   '동기화(Synchronize)에서 온 말입니다.',
   '싱크(Sync)는 업무 기준과 일정을 일치시키는 과정입니다.',
   '싱크', 'I'),
  (1, 4, '출근부 옆 벽걸이 달력의 빨간 동그라미', 
   '업무 착수부터 완료까지 걸리는 총 소요 시간을 뜻하는 용어는?',
   'Lead Time입니다.',
   '리드타임은 시작 시점부터 납품·완료까지의 기간입니다.',
   '리드타임', '4'),
  (1, 5, '출입문 옆 디지털 도어락', 
   '방 1~4에서 모은 조각(F, Y, I, 4)을 조합해 탈출 코드를 입력하세요.',
   '공유 약어 3글자 뒤에 방 4의 숫자를 붙이세요.',
   '각 방의 단서를 모아 스테이지 잠금을 해제하는 조합 문제입니다.',
   'FYI4', NULL);


