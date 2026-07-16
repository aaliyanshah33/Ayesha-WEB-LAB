-- Inkwell Library Portal - database schema & starter data
-- Import in phpMyAdmin or:  mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS inkwell_library
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inkwell_library;

DROP TABLE IF EXISTS book_requests;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name  VARCHAR(80)  NOT NULL,
  blurb VARCHAR(255) DEFAULT ''
);

CREATE TABLE books (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(160) NOT NULL,
  author      VARCHAR(120) NOT NULL,
  category_id INT,
  year        SMALLINT,
  copies      INT DEFAULT 1,
  cover       VARCHAR(255) DEFAULT '',
  summary     TEXT,
  added_on    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE members (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  name     VARCHAR(120) NOT NULL,
  email    VARCHAR(160) NOT NULL,
  plan     VARCHAR(40)  NOT NULL,
  joined   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE book_requests (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(160) NOT NULL,
  book_title VARCHAR(160) NOT NULL,
  author     VARCHAR(120) DEFAULT '',
  note       TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(160) NOT NULL,
  subject    VARCHAR(160) DEFAULT '',
  body       TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, blurb) VALUES
  ('Fiction',      'Novels, short stories and everything imagined.'),
  ('Science',      'From quantum bits to the cosmos.'),
  ('History',      'People, places and turning points.'),
  ('Technology',   'Code, systems and the digital world.'),
  ('Biography',    'Lives worth reading about.'),
  ('Poetry',       'Verse, rhythm and quiet lines.');

INSERT INTO books (title, author, category_id, year, copies, cover, summary) VALUES
  ('The Silent Archive', 'Nadia Rahman', 1, 2019, 3, 'https://picsum.photos/seed/silent/300/420', 'A librarian uncovers letters that rewrite a family history.'),
  ('Quantum, Simply', 'Dr. Imran Qadir', 2, 2021, 2, 'https://picsum.photos/seed/quantum/300/420', 'A plain-language tour of quantum ideas.'),
  ('Roads of Empire', 'Helena Voss', 3, 2015, 4, 'https://picsum.photos/seed/empire/300/420', 'How trade routes shaped the ancient world.'),
  ('Clean Enough Code', 'Marcus Lee', 4, 2022, 5, 'https://picsum.photos/seed/code/300/420', 'Pragmatic habits for maintainable software.'),
  ('Becoming Ada', 'Sophie Marren', 5, 2018, 2, 'https://picsum.photos/seed/ada/300/420', 'The life of a computing pioneer.'),
  ('Rain on Tin', 'Yusuf Kamal', 6, 2020, 1, 'https://picsum.photos/seed/rain/300/420', 'A slim collection about home and distance.');
