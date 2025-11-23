CREATE DATABASE IF NOT EXISTS school_project;
USE school_project;

CREATE TABLE subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT
);

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_id INT,
  name VARCHAR(255) NOT NULL,
  FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

CREATE TABLE lessons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  book_id INT,
  title VARCHAR(255),
  content TEXT,
  FOREIGN KEY (book_id) REFERENCES books(id)
);

CREATE TABLE questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lesson_id INT,
  question_text TEXT,
  option_1 TEXT,
  option_2 TEXT,
  option_3 TEXT,
  option_4 TEXT,
  correct_answer INT,
  FOREIGN KEY (lesson_id) REFERENCES lessons(id)
);

CREATE TABLE exams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_id INT,
  name VARCHAR(255),
  total_questions INT,
  FOREIGN KEY (subject_id) REFERENCES subjects(id)
);

CREATE TABLE results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_name VARCHAR(255),
  exam_id INT,
  score INT,
  FOREIGN KEY (exam_id) REFERENCES exams(id)
);

