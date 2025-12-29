CREATE DATABASE movie_catalog;

USE movie_catalog;

CREATE TABLE movies (
    movie_id INT AUTO_INCREMENT PRIMARY KEY,
    movie_name VARCHAR(100),
    genre VARCHAR(50),
    rating INT
);
