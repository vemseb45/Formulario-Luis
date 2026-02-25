CREATE DATABASE prueba_db;

USE prueba_db;

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,  

    username VARCHAR(50) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL

);

INSERT INTO users (username, password) VALUES ('admin', 'admin123');

INSERT INTO users (username, password) VALUES ('user', 'user123');
