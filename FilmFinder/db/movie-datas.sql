CREATE DATABASE IF NOT EXISTS movies_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_czech_ci;

USE movies_db;

CREATE TABLE IF NOT EXISTS Movie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    author VARCHAR(100),
    make_year INT,
    genre VARCHAR(30),
    descript TEXT,
    csfd_rating INT
);
