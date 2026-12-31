

CREATE DATABASE IF NOT EXISTS temp_db
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE temp_db;

DROP TABLE IF EXISTS game_records;
DROP TABLE IF EXISTS rooms_questions;
DROP TABLE IF EXISTS users;

create table users (
uid varchar(20),
pw varchar(20),
id int AUTO_INCREMENT PRIMARY KEY,
nickname varchar(20),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

create table rooms_questions (
id int AUTO_INCREMENT PRIMARY KEY,
room_number int,
title varchar(200),
content varchar(200),
answer_text varchar(200),
digit int,
hint varchar(200),
term_explanation varchar(200)



);

create table game_records (
id int PRIMARY KEY AUTO_INCREMENT,
user_id int,
clear_time_sec int,
hint_used_count int DEFAULT 0,
wrong_count int DEFAULT 0,
is_cleared int DEFAULT 0,
current_room int,
started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
,
finished_at TIMESTAMP NULL,
FOREIGN KEY (user_id) REFERENCES users(id)
);

